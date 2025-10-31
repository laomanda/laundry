<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Outlet;
use App\Models\Packages;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::pluck('id');
        $users = User::where('role', 'kasir')->pluck('id');

        for ($i = 0; $i < 200; $i++) {
            $outlet = Outlet::inRandomOrder()->first();

            $transaction = Transaction::create([
                'outlet_id' => $outlet->id,
                'kode_invoice' => 'INV/' . time() . $i,
                'customer_id' => $customers->random(),
                'user_id' => $users->random(),
                'batas_waktu' => Carbon::now()->addDays(3),
                'tgl_bayar' => Arr::random([Carbon::now()->addDays(2), null]),
                'status' => Arr::random(['baru', 'proses', 'selesai', 'diambil']),

                'dibayar' => Arr::random(['dibayar', 'belum_dibayar']),
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
            ]);

            $jumlah_item = rand(1, 30);
            for ($j = 0; $j < $jumlah_item; $j++) {
                $package = Packages::where('outlet_id', $outlet->id)->inRandomOrder()->first();

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'package_id' => $package->id,
                    'qty' => rand(1, 5),
                    'keterangan' => 'Item' . ($j + 1),
                ]);
            }
        }
    }
}
