<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\Package;
use App\Models\Packages;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $outlets = Outlet::all();
        $paketTypes = [
            ['jenis' => 'kiloan', 'nama_paket' => 'Cuci Kering Setrika', 'harga' => 8000],
            ['jenis' => 'kiloan', 'nama_paket' => 'Cuci Kering Lipat', 'harga' => 6000],
            ['jenis' => 'selimut', 'nama_paket' => 'Selimut Single', 'harga' => 15000],
            ['jenis' => 'bed_cover', 'nama_paket' => 'Bed Cover King', 'harga' => 35000],
            ['jenis' => 'kaos', 'nama_paket' => 'Kaos Satuan', 'harga' => 5000],
        ];

        foreach ($outlets as $outlet) {
            foreach ($paketTypes as $paket) {
                Packages::create([
                    'outlet_id' => $outlet->id,
                    'jenis' => $paket['jenis'],
                    'nama_paket' => $paket['nama_paket'],
                    'harga' => $paket['harga']
                ]);
            }
        }
    }
}
