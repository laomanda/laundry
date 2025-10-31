<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $outlet1 = Outlet::first()->id;
        $outlet2 = Outlet::skip(1)->first()->id;

        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'outlet_id' => $outlet1,
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Kasir Utama',
            'username' => 'kasir',
            'password' => Hash::make('password'),
            'outlet_id' => $outlet1,
            'role' => 'kasir',
        ]);

        User::create([
            'nama' => 'Pemilik Usaha',
            'username' => 'owner',
            'password' => Hash::make('password'),
            'outlet_id' => $outlet2,
            'role' => 'owner',
        ]);

        User::factory(10)->create([
            'role' => 'kasir',
        ]);
    }
}
