<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        $this->call([
            WalletSeeder::class,        // ← Ini akan panggil WalletFactory
            CategoriesSeeder::class,    // ← Ini akan panggil CategoriesFactory
            DashboardSeeder::class,     // ← Ini akan panggil DashboardFactory
            TransactionSeeder::class, 
        ]);
    }
}
