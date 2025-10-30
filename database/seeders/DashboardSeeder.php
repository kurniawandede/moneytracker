<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dashboard;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            Dashboard::create([
                'total_saldo' => $faker->numberBetween(100000, 10000000),
                'income' => $faker->numberBetween(1000, 2000000),
                'expense' => $faker->numberBetween(1000, 10000000),
                'kategori_habis' => $faker->randomElement(['Makanan', 'Transportasi', 'Belanja', 'Tagihan', 'Liburan']),
                'riwayat_transaksi' => $faker->text(30),
            ]);
        }
    }
}
