<?php

namespace Database\Seeders;

use App\Models\PDocumentStep;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PDocumentStepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stpes = [
            [
                'entitled' => 'Informations',
                'step' => 0,
                'displayed_offer' => 1
            ],
            [
                'entitled' => 'Détail biens',
                'step' => 1,
                'displayed_offer' => 1
            ],
            [
                'entitled' => 'Total prix',
                'step' => 2,
                'displayed_offer' => 1
            ],
            [
                'entitled' => 'Confirmation',
                'step' => 3,
                'displayed_offer' => 1
            ],
            [
                'entitled' => 'Contrat',
                'step' => 4,
                'displayed_offer' => 1
            ]
        ];
        foreach ($stpes as $stpe) {
            PDocumentStep::create($stpe);
        }
    }
}
