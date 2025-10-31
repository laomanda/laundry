<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 50; $i++) {
            Customer::create([
                'nama' => fake()->name(),
                'alamat' => fake()->address(),
                'jenis_kelamin' => Arr::random(['L', 'P']),
                'tlp' => fake()->unique()->phoneNumber()
            ]);
        }
    }
}
