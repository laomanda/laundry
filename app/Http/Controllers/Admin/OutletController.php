<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LogActivity; // Pastikan ini benar pathnya
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Import Rule untuk validasi unique di update

class OutletController extends Controller
{
    use LogActivity;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $outlets = Outlet::latest()->paginate(10);
            return response()->json($outlets);
        }
        return view('admin.outlets');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
            'alamat' => 'required|string',
            // --- PERUBAHAN DI SINI UNTUK VALIDASI `tlp` ---
            'tlp' => 'required|string|regex:/^[0-9]+$/|max:20|unique:outlets,tlp',
        ], [
            // Pesan kustom untuk validasi `tlp`
            'tlp.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'tlp.unique' => 'Nomor telepon ini sudah terdaftar.',
            // Anda bisa tambahkan pesan untuk 'required', 'string', 'max' jika mau
        ]);

        $outlet = Outlet::create($validatedData);

        // Logging dilakukan SETELAH data berhasil dibuat.
        $this->logActivity("Membuat outlet baru: {$outlet->name}");

        return response()->json([
            'message' => 'Outlet berhasil ditambahkan!',
            'data' => $outlet
        ], 201);
    }

    public function show(Outlet $outlet)
    {
        return response()->json($outlet);
    }

    public function update(Request $request, Outlet $outlet)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
            'alamat' => 'required|string',
            // --- PERUBAHAN DI SINI UNTUK VALIDASI `tlp` (termasuk Rule::unique) ---
            'tlp' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:20', Rule::unique('outlets')->ignore($outlet->id)],
        ], [
            // Pesan kustom untuk validasi `tlp`
            'tlp.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'tlp.unique' => 'Nomor telepon ini sudah terdaftar.',
            // Anda bisa tambahkan pesan untuk 'required', 'string', 'max' jika mau
        ]);

        $outlet->update($validatedData);

        // Pesan log disesuaikan dengan aksi 'update'.
        $this->logActivity("Memperbarui data outlet: {$outlet->name}");

        return response()->json([
            'message' => 'Outlet berhasil diperbarui!',
            'data' => $outlet
        ]);
    }

    public function destroy(Outlet $outlet)
    {
        // Simpan nama ke variabel baru sebelum dihapus.
        $outletName = $outlet->name;

        $outlet->delete();

        // Pesan log disesuaikan dengan aksi 'destroy'.
        $this->logActivity("Menghapus outlet: {$outletName}");

        return response()->json(['message' => 'Outlet berhasil dihapus!']);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $outlets = Outlet::where('name', 'LIKE', "%{$query}%")
                         ->orWhere('alamat', 'LIKE', "%{$query}%")
                         ->orWhere('tlp', 'LIKE', "%{$query}%")
                         ->latest()
                         ->paginate(10);
        return response()->json($outlets);
    }
}
