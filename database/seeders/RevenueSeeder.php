<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Revenue;
use App\Models\User;
use Illuminate\Database\Seeder;

class RevenueSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@smartdigital.com')->value('id');
        $categories = FinancialCategory::where('type', FinancialCategory::TYPE_REVENUE)->get()->keyBy('slug');
        $paymentMethods = PaymentMethod::all()->keyBy('slug');
        $clients = Client::all()->keyBy('code');

        $revenues = [
            ['reference' => 'RV-2026-0001', 'title' => 'Site corporate Atlas Commerce', 'amount' => 18000, 'revenue_date' => now()->startOfMonth()->addDays(2)->toDateString(), 'category' => 'prestation-web', 'payment' => 'virement', 'client' => 'CL-001', 'status' => Revenue::STATUS_RECEIVED],
            ['reference' => 'RV-2026-0002', 'title' => 'Maintenance applicative Bennani Tech', 'amount' => 4200, 'revenue_date' => now()->subDays(12)->toDateString(), 'category' => 'maintenance', 'payment' => 'virement', 'client' => 'CL-002', 'status' => Revenue::STATUS_RECEIVED],
            ['reference' => 'RV-2026-0003', 'title' => 'Mission consulting ERP', 'amount' => 7600, 'revenue_date' => now()->subDays(5)->toDateString(), 'category' => 'consulting', 'payment' => 'cheque', 'client' => 'CL-003', 'status' => Revenue::STATUS_DRAFT],
            ['reference' => 'RV-2026-0004', 'title' => 'Campagne marketing digital', 'amount' => 9500, 'revenue_date' => now()->subDays(1)->toDateString(), 'category' => 'marketing-digital', 'payment' => 'carte-bancaire', 'client' => 'CL-004', 'status' => Revenue::STATUS_RECEIVED],
            ['reference' => 'RV-2026-0005', 'title' => 'Formation equipe commerciale', 'amount' => 3500, 'revenue_date' => now()->subMonth()->startOfMonth()->addDays(4)->toDateString(), 'category' => 'formation', 'payment' => 'autre', 'client' => 'CL-005', 'status' => Revenue::STATUS_CANCELLED],
        ];

        foreach ($revenues as $revenue) {
            Revenue::updateOrCreate(
                ['reference' => $revenue['reference']],
                [
                    'title' => $revenue['title'],
                    'description' => 'Revenu de demonstration : ' . $revenue['title'],
                    'amount' => $revenue['amount'],
                    'revenue_date' => $revenue['revenue_date'],
                    'financial_category_id' => $categories[$revenue['category']]->id,
                    'payment_method_id' => $revenue['payment'] ? $paymentMethods[$revenue['payment']]->id : null,
                    'client_id' => $revenue['client'] ? $clients[$revenue['client']]->id : null,
                    'status' => $revenue['status'],
                    'notes' => 'Enregistrement genere pour le dashboard de demonstration.',
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
