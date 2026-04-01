<?php

namespace Database\Seeders;

use App\Models\FinancialCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FinancialCategorySeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@smartdigital.com')->value('id');

        $categories = [
            ['name' => 'Loyer', 'type' => FinancialCategory::TYPE_EXPENSE],
            ['name' => 'Internet', 'type' => FinancialCategory::TYPE_EXPENSE],
            ['name' => 'Publicite', 'type' => FinancialCategory::TYPE_EXPENSE],
            ['name' => 'Transport', 'type' => FinancialCategory::TYPE_EXPENSE],
            ['name' => 'Fournitures', 'type' => FinancialCategory::TYPE_EXPENSE],
            ['name' => 'Salaires', 'type' => FinancialCategory::TYPE_EXPENSE],
            ['name' => 'Prestation web', 'type' => FinancialCategory::TYPE_REVENUE],
            ['name' => 'Maintenance', 'type' => FinancialCategory::TYPE_REVENUE],
            ['name' => 'Consulting', 'type' => FinancialCategory::TYPE_REVENUE],
            ['name' => 'Marketing digital', 'type' => FinancialCategory::TYPE_REVENUE],
            ['name' => 'Formation', 'type' => FinancialCategory::TYPE_REVENUE],
        ];

        foreach ($categories as $category) {
            FinancialCategory::updateOrCreate(
                ['type' => $category['type'], 'slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['name'] . ' - categorie de demonstration',
                    'is_active' => true,
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
