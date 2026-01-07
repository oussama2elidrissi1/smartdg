<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'accueil',
                'title' => 'Accueil',
                'content' => 'Bienvenue sur le site de Smart Digital Groupe. Nous sommes spécialisés dans le développement d\'applications, logiciels, CRM, ERP et tout type de développement sur mesure.',
                'meta_description' => 'Smart Digital Groupe - Votre partenaire de confiance pour le développement d\'applications, logiciels, CRM, ERP et solutions sur mesure',
                'meta_keywords' => 'développement, applications, logiciels, CRM, ERP, Smart Digital',
                'is_active' => true,
            ],
            [
                'slug' => 'services',
                'title' => 'Nos Services',
                'content' => 'Découvrez notre gamme complète de services en développement d\'applications, logiciels, CRM, ERP et solutions sur mesure.',
                'meta_description' => 'Découvrez les services de Smart Digital Groupe : développement d\'applications, logiciels, CRM, ERP',
                'meta_keywords' => 'services, développement, applications, logiciels, CRM, ERP',
                'is_active' => true,
            ],
            [
                'slug' => 'a-propos',
                'title' => 'À propos de nous',
                'content' => 'Smart Digital Groupe est une société spécialisée dans le développement de solutions logicielles sur mesure. Notre équipe d\'experts vous accompagne dans tous vos projets de développement.',
                'meta_description' => 'En savoir plus sur Smart Digital Groupe, votre partenaire en développement de solutions logicielles',
                'meta_keywords' => 'à propos, Smart Digital, équipe, expertise',
                'is_active' => true,
            ],
            [
                'slug' => 'contact',
                'title' => 'Contactez-nous',
                'content' => 'Contactez-nous pour discuter de votre projet. Nous sommes là pour répondre à toutes vos questions et vous accompagner dans votre transformation digitale.',
                'meta_description' => 'Contactez Smart Digital Groupe pour vos projets de développement',
                'meta_keywords' => 'contact, Smart Digital, devis, projet',
                'is_active' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
