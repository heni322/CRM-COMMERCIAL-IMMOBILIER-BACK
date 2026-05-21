<?php

namespace Database\Seeders;

use App\Models\PClientType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PClientTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'entitled' => 'Client',
            ],
            [
                'entitled' => 'Prospect',
            ]
        ];
        foreach ($types as $type) {
            PClientType::create($type);
        }
    }
}
