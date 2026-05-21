<?php

namespace Database\Seeders;

use App\Models\PAppointmentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PAppointmentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'entitled' => 'Sur site',
            ],
            [
                'entitled' => 'Téléphonique',
            ],
        ];

        foreach ($types as $type) {
            PAppointmentType::create($type);
        }
    }
}
