<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Packages;
use App\Models\Customer;
use App\Models\Outlet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    use LogActivity;

    /**
     * Menampilkan daftar semua transaksi.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Transaction::with(['customer', 'outlet', 'user'])->latest();
            // Jika kasir, hanya tampilkan transaksi outletnya
            if (auth()->user()->role === 'kasir') {
                $query->where('outlet_id', auth()->user()->outlet_id);
            }
            return response()->json($query->paginate(15));
        }

        return view('operasional.transactions.index');
    }

    public function create()
    {
        $user = Auth::user();
        $customers = Customer::orderBy('nama')->get();

        // JIKA ADMIN, ambil SEMUA outlet. JIKA KASIR, ambil outletnya saja.
        $outlets = ($user->role === 'admin')
                    ? Outlet::all()
                    : Outlet::where('id', $user->outlet_id)->get();

        // Ambil semua paket, nanti akan difilter di frontend oleh JavaScript
        $packages = Packages::orderBy('nama_paket')->get();

        return view('operasional.transactions.create', [
            'customers' => $customers,
            'packages' => $packages,
            'outlets' => $outlets,
        ]);
    }

    /**
     * Menyimpan data transaksi baru ke database.
     * Ini adalah method inti dari fitur ini.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'outlet_id' => ['required', 'exists:outlets,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'batas_waktu' => ['required', 'date'],
            'biaya_tambahan' => ['nullable', 'numeric', 'min:0'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'pajak' => ['nullable', 'numeric', 'min:0'],
            'dibayar' => ['required', 'in:dibayar,belum_dibayar'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.package_id' => ['required', 'exists:packages,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.1'],
            'items.*.keterangan' => ['nullable', 'string'],
        ]);

        try {
            $transactionResult = DB::transaction(function () use ($validatedData) {
                $user = Auth::user();
                $transaction = Transaction::create([
                    'outlet_id' => $validatedData['outlet_id'], // Ambil dari request
                    'kode_invoice' => 'INV/' . date('Ymd') . '-' . uniqid(),
                    'customer_id' => $validatedData['customer_id'],
                    'user_id' => $user->id,
                    'batas_waktu' => $validatedData['batas_waktu'],
                    'biaya_tambahan' => $validatedData['biaya_tambahan'] ?? 0,
                    'diskon' => $validatedData['diskon'] ?? 0,
                    'pajak' => $validatedData['pajak'] ?? 0,
                    'status' => 'baru',
                    'dibayar' => $validatedData['dibayar'],
                    'tgl_bayar' => ($validatedData['dibayar'] == 'dibayar') ? now() : null,
                ]);

                foreach ($validatedData['items'] as $item) {
                    $transaction->transactionDetails()->create([
                        'package_id' => $item['package_id'],
                        'qty' => $item['qty'],
                        'keterangan' => $item['keterangan'] ?? null,
                    ]);
                }
                return $transaction->load('transactionDetails.package');
            });

            $this->logActivity("Membuat transaksi baru dengan invoice: {$transactionResult->kode_invoice}");

            return response()->json(['message' => 'Transaksi berhasil dibuat!', 'data' => $transactionResult], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat membuat transaksi.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan satu data transaksi spesifik beserta detailnya.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'outlet', 'user', 'transactionDetails.package']);
        return response()->json($transaction);
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate(['status' => ['required', 'in:baru,proses,selesai,diambil']]);
        $transaction->update(['status' => $validated['status']]);
        return response()->json(['message' => 'Status transaksi berhasil diperbarui!', 'data' => $transaction]);
    }

    public function pay(Transaction $transaction)
    {
        if ($transaction->dibayar === 'dibayar') {
            return response()->json(['message' => 'Transaksi ini sudah lunas.'], 409);
        }
        $transaction->update(['dibayar' => 'dibayar', 'tgl_bayar' => now()]);
        return response()->json(['message' => 'Pembayaran berhasil dikonfirmasi!', 'data' => $transaction]);
    }

    /**
     * Menghapus data transaksi.
     * Biasanya transaksi tidak dihapus, tapi bisa dibatalkan.
     * Untuk saat ini kita buat fungsi hapusnya.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus!']);
    }

    public function printInvoice(Transaction $transaction)
    {
        $transaction->load(['customer', 'outlet', 'user', 'transactionDetails.package']);
        $data = ['transaction' => $transaction];
        $pdf = Pdf::loadView('prints.invoice', $data);
        $pdf->setPaper('a4', 'portrait');
        $fileName = str_replace('/', '_', $transaction->kode_invoice);
        return $pdf->stream('invoice-' . $fileName . '.pdf');
    }
}
