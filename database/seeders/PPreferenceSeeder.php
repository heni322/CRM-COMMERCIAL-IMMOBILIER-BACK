<?php

namespace Database\Seeders;

use App\Models\PPreference;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PPreferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $preferences = [
            [
                'id' => 1,
                'pagination' => 10,
                'warning_notification' => 2,
                'tva' => 19,
                'devise' => 'Dinar Tunisien',
                'sigle_devise' => 'TND',
                'round' => 3,
                'image' => 'images/simpar.png',
                'society_name' => NULL,
            ],
        ];

        foreach ($preferences as $preference) {
            PPreference::create($preference);
        }
    }
}
