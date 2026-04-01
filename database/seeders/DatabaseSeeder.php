<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            PageSeeder::class,
            FinancialCategorySeeder::class,
            PaymentMethodSeeder::class,
            ClientSeeder::class,
            SupplierSeeder::class,
            ExpenseSeeder::class,
            RevenueSeeder::class,
        ]);
    }
}
