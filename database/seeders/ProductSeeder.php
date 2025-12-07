<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On récupère un utilisateur (ou on en crée un pour le test)
        $user = User::first() ?? User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        // On crée au moins un produit de test
        Product::create([
            'name'       => 'Produit de test',
            'price'      => 1000,
            'details'    => 'Ceci est un produit de test créé par le seeder.',
            'image_path' => 'products/test.png', // pas grave si l’image n’existe pas pour l’instant
            'user_id'    => $user->id,
        ]);
    }
}
