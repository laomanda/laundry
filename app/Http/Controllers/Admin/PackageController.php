<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LogActivity;
use App\Models\Outlet;
use App\Models\Package;
use App\Models\Packages;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    use LogActivity;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $packages = Packages::with('outlet')->latest()->paginate(10);
            return response()->json($packages);
        }
        $outlets = Outlet::all();
        return view('admin.packages', ['outlets' => $outlets]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $packages = Packages::with('outlet')->where('nama_paket', 'LIKE', "%{$query}%")->latest()->paginate(10);
        return response()->json($packages);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'outlet_id' => ['required', 'exists:outlets,id'],
            'jenis' => ['required', Rule::in(['kiloan', 'selimut', 'bed_cover', 'kaos', 'lain'])],
            'nama_paket' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);
        $package = Packages::create($validatedData);
        $this->logActivity("Membuat paket baru: {$package->nama_paket}");

        return response()->json(['message' => 'Paket berhasil ditambahkan!', 'data' => $package], 201);
    }

    public function show(Packages $package)
    {
        return response()->json($package->load('outlet'));
    }

    public function update(Request $request, Packages $package)
    {
        $validatedData = $request->validate([
            'outlet_id' => ['required', 'exists:outlets,id'],
            'jenis' => ['required', Rule::in(['kiloan', 'selimut', 'bed_cover', 'kaos', 'lain'])],
            'nama_paket' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);
        $package->update($validatedData);
        $this->logActivity("Memperbarui paket: {$package->nama_paket}");

        return response()->json(['message' => 'Paket berhasil diperbarui!', 'data' => $package]);
    }

    public function destroy(Packages $package)
    {
        $packageName = $package->nama_paket;
        try {
            $package->delete();
            $this->logActivity("Menghapus paket: {$packageName}");
            return response()->json(['message' => 'Paket berhasil dihapus!']);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                return response()->json(['message' => 'Gagal menghapus! Paket ini sudah pernah digunakan dalam transaksi.'], 409);
            }
            return response()->json(['message' => 'Terjadi kesalahan pada server.'], 500);
        }
    }
}
