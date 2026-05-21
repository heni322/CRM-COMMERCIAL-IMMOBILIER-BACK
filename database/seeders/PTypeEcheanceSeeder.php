<?php

namespace Database\Seeders;

use App\Models\PTypeEcheance;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PTypeEcheanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'entitled' => 'Espéce',
            ],
            [
                'entitled' => 'Traite',
            ],
            [
                'entitled' => 'Virement',
            ],
            [
                'entitled' => 'Chéque',
            ],
            [
                'entitled' => 'Crédit',
                'nature' => 1
            ],
        ];

        foreach ($types as $type) {
            PTypeEcheance::create($type);
        }
    }
}
