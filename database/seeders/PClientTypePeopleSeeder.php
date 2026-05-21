<?php

namespace Database\Seeders;


use App\Models\PClientTypePeople;
use Illuminate\Database\Seeder;

class PClientTypePeopleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'entitled' => 'Personne morale',
            ],
            [
                'entitled' => 'Personne physique',
            ]
        ];
        foreach ($types as $type) {
            PClientTypePeople::create($type);
        }
    }
}
