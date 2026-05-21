<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PPieceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'entitled' => 'S1',
            ],
            [
                'entitled' => 'S2',
            ],
            [
                'entitled' => 'S3',
            ],
            [
                'entitled' => 'S4',
            ],
            [
                'entitled' => 'Duplex',
            ],
            [
                'entitled' => 'Triplex',
            ],
            [
                'entitled' => 'Villa',
            ]
        ];

        DB::table('p_pieces')->insert($data);
    }
}
