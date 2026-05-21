<?php

namespace Database\Seeders;

use App\Models\PTVA;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PTVASeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tvas = [
            [
                'tva' => 7,
            ],
            [
                'tva' => 13,
            ],
            [
                'tva' => 19,
            ],
        ];

        foreach ($tvas as $tva) {
            PTVA::create($tva);
        }
    }
}
