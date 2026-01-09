<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tricycles pour enfants',
                'description' => 'Tricycles sûrs et amusants pour les enfants, avec des designs colorés et ergonomiques.',
            ],
            [
                'name' => 'Tricycles adultes',
                'description' => 'Tricycles pour adultes pour les loisirs ou la mobilité urbaine, robustes et confortables.',
            ],
            [
                'name' => 'Tricycles électriques',
                'description' => 'Tricycles électriques pour un déplacement facile et écologique, avec batterie longue durée.',
            ],
            [
                'name' => 'Accessoires pour tricycles',
                'description' => 'Tout ce dont vous avez besoin pour vos tricycles : paniers, housses, casques et plus encore.',
            ],
            [
                'name' => 'Pièces détachées',
                'description' => 'Roues, guidons, pédales et autres pièces détachées pour réparer ou personnaliser votre tricycle.',
            ],
        ];

        foreach ($categories as $categoryData) {
            // Génère un slug basé sur le nom
            $categoryData['slug'] = Str::slug($categoryData['name']);
            Category::create($categoryData);
        }
    }
}
