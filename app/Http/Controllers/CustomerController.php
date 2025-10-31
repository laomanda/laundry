<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    use LogActivity;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $customers = Customer::latest()->paginate(10);
            return response()->json($customers);
        }
        return view('operasional.customers');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $customers = Customer::where('nama', 'LIKE', "%{$query}%")
                         ->orWhere('tlp', 'LIKE', "%{$query}%")
                         ->latest()->paginate(10);
        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            // --- PERUBAHAN DI SINI UNTUK VALIDASI `tlp` ---
            'tlp' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:20', 'unique:customers,tlp'],
        ], [
            // Pesan kustom untuk validasi `tlp`
            'tlp.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'tlp.unique' => 'Nomor telepon ini sudah terdaftar.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            // Anda bisa tambahkan pesan untuk 'required', 'string', 'max' jika mau
        ]);
        $customer = Customer::create($validatedData);
        $this->logActivity("Mendaftarkan pelanggan baru: {$customer->nama}");

        return response()->json(['message' => 'Pelanggan berhasil diregistrasi!', 'data' => $customer], 201);
    }

    public function show(Customer $customer)
    {
        return response()->json($customer->load(['transactions' => function ($query) {
            $query->latest()->with(['outlet', 'user']);
        }]));
    }

    public function update(Request $request, Customer $customer)
    {
        $validatedData = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            // --- PERUBAHAN DI SINI UNTUK VALIDASI `tlp` (termasuk Rule::unique) ---
            'tlp' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:20', Rule::unique('customers')->ignore($customer->id)],
        ], [
            // Pesan kustom untuk validasi `tlp`
            'tlp.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'tlp.unique' => 'Nomor telepon ini sudah terdaftar.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            // Anda bisa tambahkan pesan untuk 'required', 'string', 'max' jika mau
        ]);
        $customer->update($validatedData);
        $this->logActivity("Memperbarui data pelanggan: {$customer->nama}");

        return response()->json(['message' => 'Data pelanggan berhasil diperbarui!', 'data' => $customer]);
    }

    public function destroy(Customer $customer)
    {
        $customerName = $customer->nama;
        try {
            $customer->delete();
            $this->logActivity("Menghapus data pelanggan: {$customerName}");
            return response()->json(['message' => 'Data pelanggan berhasil dihapus!']);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                return response()->json(['message' => 'Gagal menghapus! Pelanggan ini sudah memiliki riwayat transaksi.'], 409);
            }
            return response()->json(['message' => 'Terjadi kesalahan pada server.'], 500);
        }
    }
}
