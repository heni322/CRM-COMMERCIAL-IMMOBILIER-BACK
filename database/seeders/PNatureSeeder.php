<?php

namespace Database\Seeders;

use App\Models\PNature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PNatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            [
                'nature' => 0,
                'entitled' => 'Offre de prix',
                'description' => 'Offre Etape',
                'model' => 'DDocumentHeader',
                'color' => 'primary',
            ],
            [
                'nature' => 1,
                'entitled' => 'Lettre de réservation',
                'description' => 'Lettre de réservation Etape',
                'model' => 'DDocumentHeader',
                'color' => 'primary',
            ],
            [
                'nature' => 2,
                'entitled' => 'Promesse de vente',
                'description' => 'Promesse Etape',
                'model' => 'DDocumentHeader',
                'color' => 'secondary',
            ],
            [
                'nature' => 3,
                'entitled' => 'Contrat',
                'description' => 'Contrat Etape',
                'model' => 'DDocumentHeader',
                'color' => 'success',
            ]
        ];
        foreach ($states as $state) {
            PNature::create($state);
        }
    }
}
