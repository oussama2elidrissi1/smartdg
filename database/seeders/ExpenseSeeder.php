<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@smartdigital.com')->value('id');
        $categories = FinancialCategory::where('type', FinancialCategory::TYPE_EXPENSE)->get()->keyBy('slug');
        $paymentMethods = PaymentMethod::all()->keyBy('slug');
        $suppliers = Supplier::all()->keyBy('code');

        $expenses = [
            ['reference' => 'CH-2026-0001', 'title' => 'Loyer bureau janvier', 'amount' => 8500, 'expense_date' => now()->startOfMonth()->toDateString(), 'category' => 'loyer', 'payment' => 'virement', 'supplier' => 'FR-002', 'status' => Expense::STATUS_PAID],
            ['reference' => 'CH-2026-0002', 'title' => 'Abonnement internet fibre', 'amount' => 690, 'expense_date' => now()->subDays(10)->toDateString(), 'category' => 'internet', 'payment' => 'virement', 'supplier' => 'FR-001', 'status' => Expense::STATUS_PAID],
            ['reference' => 'CH-2026-0003', 'title' => 'Campagne publicitaire Meta', 'amount' => 3200, 'expense_date' => now()->subDays(6)->toDateString(), 'category' => 'publicite', 'payment' => 'carte-bancaire', 'supplier' => 'FR-003', 'status' => Expense::STATUS_PAID],
            ['reference' => 'CH-2026-0004', 'title' => 'Achat fournitures bureau', 'amount' => 980, 'expense_date' => now()->subDays(3)->toDateString(), 'category' => 'fournitures', 'payment' => 'especes', 'supplier' => 'FR-004', 'status' => Expense::STATUS_DRAFT],
            ['reference' => 'CH-2026-0005', 'title' => 'Transport equipe client', 'amount' => 450, 'expense_date' => now()->subDays(2)->toDateString(), 'category' => 'transport', 'payment' => 'especes', 'supplier' => 'FR-005', 'status' => Expense::STATUS_CANCELLED],
            ['reference' => 'CH-2026-0006', 'title' => 'Avance salaires freelance', 'amount' => 6400, 'expense_date' => now()->subMonth()->startOfMonth()->toDateString(), 'category' => 'salaires', 'payment' => 'virement', 'supplier' => null, 'status' => Expense::STATUS_PAID],
        ];

        foreach ($expenses as $expense) {
            Expense::updateOrCreate(
                ['reference' => $expense['reference']],
                [
                    'title' => $expense['title'],
                    'description' => 'Charge de demonstration : ' . $expense['title'],
                    'amount' => $expense['amount'],
                    'expense_date' => $expense['expense_date'],
                    'financial_category_id' => $categories[$expense['category']]->id,
                    'payment_method_id' => $expense['payment'] ? $paymentMethods[$expense['payment']]->id : null,
                    'supplier_id' => $expense['supplier'] ? $suppliers[$expense['supplier']]->id : null,
                    'status' => $expense['status'],
                    'notes' => 'Enregistrement genere pour le dashboard de demonstration.',
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
