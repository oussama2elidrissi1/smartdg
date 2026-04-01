<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = ['Especes', 'Virement', 'Cheque', 'Carte bancaire', 'Autre'];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['slug' => Str::slug($method)],
                [
                    'name' => $method,
                    'description' => 'Mode de paiement ' . strtolower($method),
                    'is_active' => true,
                ]
            );
        }
    }
}
