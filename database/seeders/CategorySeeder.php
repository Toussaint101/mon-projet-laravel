<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Fromages frais', 'description' => 'Fromages à pâte fraîche et onctueuse.'],
            ['nom' => 'Pâtes molles', 'description' => 'Fromages à croûte fleurie ou lavée.'],
            ['nom' => 'Pâtes pressées', 'description' => 'Fromages à pâte pressée cuite ou non cuite.'],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insert([
                'nom' => $cat['nom'],
                'slug' => Str::slug($cat['nom']),
                'description' => $cat['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
