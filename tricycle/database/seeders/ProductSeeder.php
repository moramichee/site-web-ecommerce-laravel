<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Tricycles pour enfants (category_id = 1)
            [
                'name' => 'Tricycle Classic Enfant',
                'description' => 'Un tricycle sûr et coloré pour les enfants de 2 à 5 ans, avec pédales faciles à utiliser.',
                'price' => 79,
                'stock' => 50,
                'category_id' => 1,
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Tricycle Sport Enfant',
                'description' => 'Tricycle léger et maniable pour les enfants, avec siège réglable et design sportif.',
                'price' => 100, // arrondi à l'entier
                'stock' => 30,
                'category_id' => 1,
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Tricycle Deluxe Enfant',
                'description' => 'Tricycle haut de gamme pour enfants avec panier, sonnette et couleurs vives.',
                'price' => 130, // arrondi à l'entier
                'stock' => 20,
                'category_id' => 1,
                'featured' => false,
                'active' => true,
            ],

            // Tricycles adultes (category_id = 2)
            [
                'name' => 'Tricycle Urbain Adulte',
                'description' => 'Tricycle confortable pour adultes, idéal pour les trajets en ville avec panier arrière.',
                'price' => 500, // arrondi à l'entier
                'stock' => 15,
                'category_id' => 2,
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Tricycle Loisirs Adulte',
                'description' => 'Tricycle pour balades et loisirs, stable et robuste, cadre en acier résistant.',
                'price' => 600, // arrondi à l'entier
                'stock' => 10,
                'category_id' => 2,
                'featured' => false,
                'active' => true,
            ],

            // Tricycles électriques (category_id = 3)
            [
                'name' => 'Tricycle Électrique Ville',
                'description' => 'Tricycle électrique pour adultes, batterie longue autonomie et assistance motorisée.',
                'price' => 1300, // arrondi à l'entier
                'stock' => 8,
                'category_id' => 3,
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Tricycle Électrique Loisirs',
                'description' => 'Tricycle électrique conçu pour le confort et les loisirs en plein air.',
                'price' => 1400, // arrondi à l'entier
                'stock' => 5,
                'category_id' => 3,
                'featured' => false,
                'active' => true,
            ],

            // Accessoires pour tricycles (category_id = 4)
            [
                'name' => 'Panier avant pour tricycle',
                'description' => 'Panier pratique pour transporter vos affaires sur votre tricycle.',
                'price' => 30, // arrondi à l'entier
                'stock' => 100,
                'category_id' => 4,
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Housse de protection',
                'description' => 'Housse imperméable pour protéger votre tricycle de la pluie et de la poussière.',
                'price' => 20, // arrondi à l'entier
                'stock' => 80,
                'category_id' => 4,
                'featured' => false,
                'active' => true,
            ],

            // Pièces détachées (category_id = 5)
            [
                'name' => 'Roue de rechange tricycle enfant',
                'description' => 'Roue avant ou arrière compatible avec la plupart des tricycles pour enfants.',
                'price' => 25, // arrondi à l'entier
                'stock' => 50,
                'category_id' => 5,
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Guidon universel',
                'description' => 'Guidon de rechange pour tricycle adulte ou enfant, facile à installer.',
                'price' => 35, // arrondi à l'entier
                'stock' => 30,
                'category_id' => 5,
                'featured' => false,
                'active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
