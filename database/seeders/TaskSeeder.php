<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tasks')->truncate();

        DB::table('tasks')->insert([
            [
                'title' => 'Hôtel ↔ Voyage (règle unique)',
                'description' => 'On a cadré la logique : un hôtel est lié au voyage, et surtout le calcul du total de places doit venir uniquement des chambres',
                'status' => 'terminé',
                'priority' => 'haute',
                'estimated_days' => 1.5,
                'start_date' => '2025-03-12',
                'due_date' => null,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'gestion du module Reservations',
                'description' => 'CRUD + la gestion des Status + liaison avec la table Client',
                'status' => 'terminé',
                'priority' => 'moyenne',
                'estimated_days' => 1,
                'start_date' => null,
                'due_date' => null,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Gestion des partenaire',
                'description' => 'CRUD + les règles de commission + Creation d\'un partenaire + permission',
                'status' => 'en_test',
                'priority' => 'moyenne',
                'estimated_days' => 2,
                'start_date' => null,
                'due_date' => null,
                'notes' => 'En test valider par Oussama',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Communication entres Agences',
                'description' => 'Inbox Email + ajoutes des email entre agence',
                'status' => 'terminé',
                'priority' => 'moyenne',
                'estimated_days' => 1.5,
                'start_date' => null,
                'due_date' => null,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Dashboard (Vue globale)',
                'description' => 'Statistique charts graphique',
                'status' => 'terminé',
                'priority' => 'basse',
                'estimated_days' => 1,
                'start_date' => null,
                'due_date' => null,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Correctif des bugs Calendrier',
                'description' => 'Ajustement des petites probleme cote code',
                'status' => 'terminé',
                'priority' => 'basse',
                'estimated_days' => 0.5,
                'start_date' => null,
                'due_date' => '2025-03-19',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Front-end',
                'description' => 'Modification de l\'IHM detail Circuit + Ajustement et Correction bugs Backend (Vols + gestion Categorie + ajustement des parametre) + liaison avec frontend',
                'status' => 'terminé',
                'priority' => 'moyenne',
                'estimated_days' => 5,
                'start_date' => '2026-03-03',
                'due_date' => '2025-03-11',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
