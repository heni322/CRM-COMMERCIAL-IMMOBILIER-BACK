<?php

namespace Database\Seeders;

use App\Models\PUsageType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PUsageTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'entitled' => 'Vente',
            ],
            [
                'entitled' => 'Location',
            ]
        ];

        foreach ($types as $type) {
            PUsageType::create($type);
        }
    }
}
