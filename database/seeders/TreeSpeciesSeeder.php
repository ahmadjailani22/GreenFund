<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TreeSpecies;

class TreeSpeciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $species = [
            [
                'name' => 'Mangrove',
                'description' => 'Pohon mangrove untuk konservasi pantai dan ekosistem laut.',
                'price' => 50000,
                'image' => null
            ],
            [
                'name' => 'Sengon',
                'description' => 'Pohon sengon cepat tumbuh untuk reboisasi hutan.',
                'price' => 100000,
                'image' => null
            ],
            [
                'name' => 'Jati',
                'description' => 'Pohon jati berkualitas tinggi untuk hutan jangka panjang.',
                'price' => 250000,
                'image' => null
            ],
            [
                'name' => 'Mahoni',
                'description' => 'Pohon mahoni untuk keberlanjutan dan keindahan hutan.',
                'price' => 500000,
                'image' => null
            ],
            [
                'name' => 'Akasia',
                'description' => 'Pohon akasia tahan kering untuk daerah kering.',
                'price' => 100000,
                'image' => null
            ],
        ];

        foreach ($species as $item) {
            TreeSpecies::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
