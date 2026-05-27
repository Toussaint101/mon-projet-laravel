<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = DB::table('categories')->pluck('id', 'nom');

        $produits = [
            [
                'nom'           => 'Mozzarella',
                'description'   => 'Fromage italien frais à pâte filée.',
                'prix'          => 8500,
                'image'         => 'images/produits/mozzarella.jpg',  // ← chemin local
                'stock'         => 45,
                'affinage'      => 'Aucun',
                'origine_lait'  => 'Vache',
                'categorie_nom' => 'Fromages frais',
            ],
            [
                'nom'           => 'Gouda',
                'description'   => 'Fromage hollandais à pâte pressée.',
                'prix'          => 12000,
                'image'         => 'images/produits/gouda.jpg',  // ← chemin local
                'stock'         => 28,
                'affinage'      => '3 mois',
                'origine_lait'  => 'Vache',
                'categorie_nom' => 'Pâtes pressées',
            ],
            [
                'nom'           => 'Camembert',
                'description'   => 'Fromage normand à pâte molle et croûte fleurie.',
                'prix'          => 9500,
                'image'         => 'images/produits/camembert.jpg',  // ← chemin local
                'stock'         => 15,
                'affinage'      => '4 semaines',
                'origine_lait'  => 'Vache',
                'categorie_nom' => 'Pâtes molles',
            ],
        ];
        foreach ($produits as $p) {
            DB::table('produits')->insert([
                'nom' => $p['nom'],
                'slug' => Str::slug($p['nom']),
                'description' => $p['description'],
                'prix' => $p['prix'],
                'image' => $p['image'],
                'stock' => $p['stock'],
                'affinage' => $p['affinage'],
                'origine_lait' => $p['origine_lait'],
                'categorie_id' => $categories[$p['categorie_nom']],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
