<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Outlet::create([
            'name' => 'CleanFast Laundry Cabang Pusat',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta Pusat',
            'tlp' => '021123456'
        ]);

        Outlet::create([
            'name' => 'CleanFast Laundry Cabang Selatan',
            'alamat' => 'Jl. Jend. Sudirman No. 25, Jakarta Selatan',
            'tlp' => '0217891011'
        ]);

        Outlet::create([
            'name' => 'CleanFast Laundry Cabang Timur',
            'alamat' => 'Jl. Pahlawan Revolusi No. 5, Jakarta Timur',
            'tlp' => '0211213141'
        ]);
    }
}
