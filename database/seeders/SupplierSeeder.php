<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@smartdigital.com')->value('id');

        $suppliers = [
            ['code' => 'FR-001', 'name' => 'Maroc Telecom Pro', 'company' => 'Maroc Telecom', 'email' => 'pro@iam.ma', 'phone' => '+212500000201', 'city' => 'Rabat'],
            ['code' => 'FR-002', 'name' => 'Immo Fes Centre', 'company' => 'Immo Fes Centre', 'email' => 'contact@immofes.ma', 'phone' => '+212500000202', 'city' => 'Fes'],
            ['code' => 'FR-003', 'name' => 'Ads Factory', 'company' => 'Ads Factory', 'email' => 'finance@adsfactory.ma', 'phone' => '+212500000203', 'city' => 'Casablanca'],
            ['code' => 'FR-004', 'name' => 'Office Equip', 'company' => 'Office Equip', 'email' => 'sales@officeequip.ma', 'phone' => '+212500000204', 'city' => 'Meknes'],
            ['code' => 'FR-005', 'name' => 'Trans Atlas', 'company' => 'Trans Atlas', 'email' => 'admin@transatlas.ma', 'phone' => '+212500000205', 'city' => 'Tanger'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['code' => $supplier['code']],
                array_merge($supplier, [
                    'address' => 'Adresse demo ' . $supplier['city'],
                    'notes' => 'Fournisseur de demonstration pour le module interne.',
                    'is_active' => true,
                    'created_by' => $adminId,
                ])
            );
        }
    }
}
