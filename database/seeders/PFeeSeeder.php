<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PFeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('p_fees')->insert([
            ['id' => 1, 'cpf' => '* 1 / 100', 'registration_fees' => '600', 'registration_fees_compl' => '0', 'condition' => '<= 499000'],
            ['id' => 2, 'cpf' => '* 1 / 100', 'registration_fees' => '* 3 / 100', 'registration_fees_compl' => '* 1 / 100', 'condition' => 'rand(500000,999999)'],
            ['id' => 3, 'cpf' => '* 2 / 100', 'registration_fees' => '* 3 / 100', 'registration_fees_compl' => '* 4 / 100', 'condition' => '>= 1000000'],
        ]);
    }
}
