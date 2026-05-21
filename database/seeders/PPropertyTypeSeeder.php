<?php

namespace Database\Seeders;

use App\Models\PPropertyType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PPropertyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'entitled' => 'Appartement',
            ],
            [
                'entitled' => 'Commercial',
            ],
            [
                'entitled' => 'Parking',
            ],
            [
                'entitled' => 'Cellier',
            ]
        ];

        foreach ($types as $type) {
            PPropertyType::create($type);
        }
    }
}
