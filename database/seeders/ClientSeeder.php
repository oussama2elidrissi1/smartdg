<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@smartdigital.com')->value('id');

        $clients = [
            ['code' => 'CL-001', 'name' => 'Nadia El Idrissi', 'company' => 'Atlas Commerce', 'email' => 'nadia@atlas-commerce.ma', 'phone' => '+212600000101', 'city' => 'Fes'],
            ['code' => 'CL-002', 'name' => 'Youssef Bennani', 'company' => 'Bennani Tech', 'email' => 'contact@bennani-tech.ma', 'phone' => '+212600000102', 'city' => 'Casablanca'],
            ['code' => 'CL-003', 'name' => 'Sara Filali', 'company' => 'Filali Conseil', 'email' => 'sara@filaliconseil.ma', 'phone' => '+212600000103', 'city' => 'Rabat'],
            ['code' => 'CL-004', 'name' => 'Karim Tazi', 'company' => 'Tazi Logistics', 'email' => 'karim@tazilogistics.ma', 'phone' => '+212600000104', 'city' => 'Tanger'],
            ['code' => 'CL-005', 'name' => 'Imane Lahlou', 'company' => 'Lahlou Studio', 'email' => 'imane@lahloustudio.ma', 'phone' => '+212600000105', 'city' => 'Marrakech'],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(
                ['code' => $client['code']],
                array_merge($client, [
                    'address' => 'Adresse demo ' . $client['city'],
                    'notes' => 'Client de demonstration pour le module interne.',
                    'is_active' => true,
                    'created_by' => $adminId,
                ])
            );
        }
    }
}
