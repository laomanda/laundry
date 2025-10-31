<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsReportExport;
use App\Models\Customer;
use App\Models\Outlet;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user()->load('outlet');

        if (!$request->wantsJson()) {
            switch ($user->role) {
                case 'admin':
                    return view('admin.dashboard');
                case 'owner':
                    return view('owner.dashboard');
                case 'kasir':
                    return view('kasir.dashboard');
                default:
                    return 'Dashboard untuk ' . $user->role . ' sedang dalam pengembangan.';
            }
        }

        try {
            $data = [];
            if ($user->role === 'admin') {
                $data = $this->getAdminDashboardData();
            } elseif ($user->role === 'owner') {
                $data = $this->getOwnerDashboardData();
            } elseif ($user->role === 'kasir') {
                if (!$user->outlet_id) {
                    // Jaring pengaman jika kasir tidak terikat ke outlet
                    return response()->json(['error' => 'Kasir tidak terikat pada outlet manapun.'], 400);
                }

                $outletId = $user->outlet_id;

                // --- LOGIKA BARU UNTUK MENGHITUNG PEMASUKAN ---
                $totalPemasukanOutlet = Transaction::where('transactions.outlet_id', $outletId)
                    ->where('transactions.dibayar', 'dibayar')
                    ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
                    ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
                    ->sum(DB::raw('COALESCE(transaction_details.qty, 0) * COALESCE(packages.harga, 0) + COALESCE(transactions.biaya_tambahan, 0) - COALESCE(transactions.diskon, 0) + COALESCE(transactions.pajak, 0)'));

                $pemasukanHariIni = Transaction::where('transactions.outlet_id', $outletId)
                    ->where('transactions.dibayar', 'dibayar')
                    ->whereDate('transactions.created_at', today())
                    ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
                    ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
                    ->sum(DB::raw('COALESCE(transaction_details.qty, 0) * COALESCE(packages.harga, 0) + COALESCE(transactions.biaya_tambahan, 0) - COALESCE(transactions.diskon, 0) + COALESCE(transactions.pajak, 0)'));
                // --- AKHIR LOGIKA BARU ---

                $data = [
                    'transaksi_diproses_outlet' => Transaction::where('outlet_id', $outletId)->where('status', 'proses')->count(),
                    'transaksi_selesai_outlet'  => Transaction::where('outlet_id', $outletId)->where('status', 'selesai')->count(),
                    'total_pemasukan_outlet'    => $totalPemasukanOutlet,
                    'pemasukan_hari_ini'        => $pemasukanHariIni,
                ];
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan saat memproses data: ' . $e->getMessage()], 500);
        }
    }

    private function getAdminDashboardData(): array
    {
        $data = [];
        $data['total_outlet'] = Outlet::count();
        $data['total_pelanggan'] = Customer::count();
        $data['total_pemasukan'] = $this->calculateTotalRevenue();
        $data['transaksi_baru'] = Transaction::where('status', 'baru')->count();
        $data['lineChart'] = $this->getLineChartData();
        $data['donutChart'] = $this->getDonutChartData();
        return $data;
    }

    private function getOwnerDashboardData(): array
    {
        $data = $this->getAdminDashboardData(); // Owner mendapatkan semua data Admin
        $data['total_pemasukan_bulan_ini'] = $this->calculateTotalRevenue(Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth());
        $totalTransactions = Transaction::count();
        $paidTransactions = Transaction::where('dibayar', 'dibayar')->count();
        $data['persentase_lunas'] = $totalTransactions > 0 ? ($paidTransactions / $totalTransactions) * 100 : 0;
        $data['pelanggan_baru_bulan_ini'] = Customer::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $data['outletPerformanceChart'] = $this->getOutletPerformanceData();
        // Menambahkan metrik tambahan
        $data['persentase_hutang'] = 100 - $data['persentase_lunas'];
        $data['rata_rata_transaksi'] = $paidTransactions > 0 ? $this->calculateTotalRevenue() / $paidTransactions : 0;
        $data['paket_terlaris'] = $this->getTopRevenuePackage();
        return $data;
    }

    private function getKasirDashboardData($user): array
    {
        if (!$user->outlet_id) {
            throw new \Exception('Kasir tidak memiliki outlet yang terkait');
        }
        $outletId = $user->outlet_id;
        return [
            'transaksi_diproses_outlet' => Transaction::where('outlet_id', $outletId)->where('status', 'proses')->count(),
            'transaksi_selesai_outlet' => Transaction::where('outlet_id', $outletId)->where('status', 'selesai')->count(),
        ];
    }

    private function calculateTotalRevenue($startDate = null, $endDate = null)
    {
        $query = Transaction::where('transactions.dibayar', 'dibayar');
        if ($startDate && $endDate) {
            $query->whereBetween('transactions.created_at', [$startDate, $endDate]);
        }
        return $query->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
            ->sum(DB::raw('COALESCE(transaction_details.qty, 0) * COALESCE(packages.harga, 0) + COALESCE(transactions.biaya_tambahan, 0) - COALESCE(transactions.diskon, 0) + COALESCE(transactions.pajak, 0)'));
    }

    private function getLineChartData()
    {
        $lineChartData = Transaction::query()
            ->select(DB::raw('DATE(transactions.created_at) as date'), DB::raw('SUM(COALESCE(transaction_details.qty, 0) * COALESCE(packages.harga, 0) + COALESCE(transactions.biaya_tambahan, 0) - COALESCE(transactions.diskon, 0) + COALESCE(transactions.pajak, 0)) as total'))
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
            ->where('transactions.dibayar', 'dibayar')->where('transactions.created_at', '>=', now()->subDays(6))
            ->groupBy('date')->orderBy('date', 'asc')->get();
        return ['labels' => $lineChartData->pluck('date')->map(fn($d) => Carbon::parse($d)->format('d M')), 'values' => $lineChartData->pluck('total')];
    }

    private function getDonutChartData()
    {
        $donutChartData = TransactionDetail::query()->select('packages.nama_paket', DB::raw('COUNT(transaction_details.package_id) as total_dibeli'))
            ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
            ->groupBy('packages.nama_paket')->orderBy('total_dibeli', 'desc')->limit(5)->get();
        return ['labels' => $donutChartData->pluck('nama_paket'), 'values' => $donutChartData->pluck('total_dibeli')];
    }

    private function getOutletPerformanceData()
    {
        $outletPerformance = Transaction::where('transactions.dibayar', 'dibayar')->whereMonth('transactions.created_at', now()->month)
            ->join('outlets', 'transactions.outlet_id', '=', 'outlets.id')
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
            ->select('outlets.name as nama_outlet', DB::raw('SUM(COALESCE(transaction_details.qty, 0) * COALESCE(packages.harga, 0) + COALESCE(transactions.biaya_tambahan, 0) - COALESCE(transactions.diskon, 0) + COALESCE(transactions.pajak, 0)) as total_pemasukan'))
            ->groupBy('outlets.name')->orderByDesc('total_pemasukan')->limit(5)->get();
        return ['labels' => $outletPerformance->pluck('nama_outlet'), 'values' => $outletPerformance->pluck('total_pemasukan')];
    }

    private function getTopRevenuePackage()
    {
        return TransactionDetail::query()
            ->select('packages.nama_paket', DB::raw('SUM(COALESCE(transaction_details.qty, 0) * COALESCE(packages.harga, 0)) as total_revenue'), DB::raw('COUNT(transaction_details.id) as total_qty'))
            ->join('packages', 'transaction_details.package_id', '=', 'packages.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.dibayar', 'dibayar')->groupBy('packages.nama_paket')
            ->orderBy('total_revenue', 'desc')->first();
    }

    public function showReportPage()
    {
        $outlets = in_array(auth()->user()->role, ['admin', 'owner']) ? Outlet::all() : collect([]);
        return view('laporan.transactions', ['outlets' => $outlets]);
    }

    private function getFilteredTransactions(Request $request): Builder
    {
        $query = Transaction::query()
            ->with(['customer', 'outlet', 'user'])
            ->whereBetween('transactions.created_at', [$request->start_date, $request->end_date . ' 23:59:59']);

        if ($request->filled('outlet_id')) {
            $query->where('transactions.outlet_id', $request->outlet_id);
        }

        if ($request->filled('dibayar')) {
            $query->where('transactions.dibayar', $request->dibayar);
        }

        if ($request->filled('search')) {
            $searchQuery = $request->search;
            $query->where(function ($q) use ($searchQuery) {
                $q->where('transactions.kode_invoice', 'like', "%{$searchQuery}%")
                    ->orWhereHas('customer', function ($subQ) use ($searchQuery) {
                        $subQ->where('nama', 'like', "%{$searchQuery}%");
                    });
            });
        }

        $user = Auth::user();
        if ($user->role === 'kasir') {
            if (!$user->outlet_id) {
                throw new \Exception('Kasir tidak memiliki outlet yang terkait');
            }
            $query->where('transactions.outlet_id', $user->outlet_id);
        }

        return $query;
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'outlet_id'  => 'nullable|exists:outlets,id',
            'dibayar'    => 'nullable|in:dibayar,belum_dibayar',
            'search'     => 'nullable|string',
        ]);

        try {
            $transactions = $this->getFilteredTransactions($request)
                ->with(['transactionDetails.package'])
                ->latest('transactions.created_at')
                ->get();

            // Calculate total_bayar for each transaction
            $transactions->each(function ($transaction) {
                $totalHargaPaket = $transaction->transactionDetails->sum(function ($detail) {
                    return ($detail->qty ?: 0) * ($detail->package->harga ?: 0);
                });

                $transaction->total_harga_paket = $totalHargaPaket;
                $transaction->total_bayar = $totalHargaPaket +
                    ($transaction->biaya_tambahan ?: 0) -
                    ($transaction->diskon ?: 0) +
                    ($transaction->pajak ?: 0);
            });

            $totalPemasukan = $transactions->where('dibayar', 'dibayar')->sum('total_bayar');

            return response()->json([
                'filters'          => $request->all(),
                'total_transaksi'  => $transactions->count(),
                'total_pemasukan'  => $totalPemasukan,
                'data'             => $transactions,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menggenerate laporan: ' . $e->getMessage()], 500);
        }
    }

    public function exportReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'outlet_id'  => 'nullable|exists:outlets,id',
            'dibayar'    => 'nullable|in:dibayar,belum_dibayar',
            'search'     => 'nullable|string',
        ]);

        try {
            $transactions = $this->getFilteredTransactions($request)
                ->with(['transactionDetails.package'])
                ->latest('transactions.created_at')
                ->get();

            // Calculate total_bayar for each transaction
            $transactions->each(function ($transaction) {
                $totalHargaPaket = $transaction->transactionDetails->sum(function ($detail) {
                    return ($detail->qty ?: 0) * ($detail->package->harga ?: 0);
                });

                $transaction->total_harga_paket = $totalHargaPaket;
                $transaction->total_bayar = $totalHargaPaket +
                    ($transaction->biaya_tambahan ?: 0) -
                    ($transaction->diskon ?: 0) +
                    ($transaction->pajak ?: 0);
            });

            return Excel::download(new TransactionsReportExport($transactions), 'laporan_transaksi.xlsx');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengexport laporan: ' . $e->getMessage()], 500);
        }
    }
}
