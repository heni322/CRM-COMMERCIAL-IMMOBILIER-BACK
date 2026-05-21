<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PBankListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('p_bank_lists')->insert([
            ['id' => 1, 'entitled' => 'ALUBAF - ALUBAF', 'description' => NULL],
            ['id' => 2, 'entitled' => 'ATB - Arab Tunisian Bank', 'description' => NULL],
            ['id' => 3, 'entitled' => 'BNA - Banque Nationale Agricole en Tunisie', 'description' => NULL],
            ['id' => 4, 'entitled' => 'Attijari Bank - Attijari Bank', 'description' => NULL],
            ['id' => 5, 'entitled' => 'BT - Banque de Tunisie', 'description' => NULL],
            ['id' => 6, 'entitled' => 'Amen Bank - Amen Bank', 'description' => NULL],
            ['id' => 7, 'entitled' => 'BIAT - Banque internationale arabe de Tunisie', 'description' => NULL],
            ['id' => 8, 'entitled' => 'STB - Société tunisienne de banque', 'description' => NULL],
            ['id' => 9, 'entitled' => 'UBCI - Union bancaire pour le commerce et l\'industrie', 'description' => NULL],
            ['id' => 10, 'entitled' => 'UIB - Union internationale de banques', 'description' => NULL],
            ['id' => 11, 'entitled' => 'BH Bank - BH Bank', 'description' => NULL],
            ['id' => 12, 'entitled' => 'CITIBANK - Citi Bank', 'description' => NULL],
            ['id' => 13, 'entitled' => 'BTK - Banque tuniso-koweïtienne', 'description' => NULL],
            ['id' => 14, 'entitled' => 'TSB - Tunisian Saudi Bank', 'description' => NULL],
            ['id' => 15, 'entitled' => 'QNB - Qatar National Bank', 'description' => NULL],
            ['id' => 16, 'entitled' => 'BTE - Banque de Tunisie et des Émirats', 'description' => NULL],
            ['id' => 17, 'entitled' => 'BANQUE ZITOUNA - Banque Zitouna', 'description' => NULL],
            ['id' => 18, 'entitled' => 'BTL - Banque Tuniso-Libyenne', 'description' => NULL],
            ['id' => 19, 'entitled' => 'BTS - Banque tunisienne de solidarité', 'description' => NULL],
            ['id' => 20, 'entitled' => 'BANK ABC - Bank ABC', 'description' => NULL],
            ['id' => 21, 'entitled' => 'BFPME - BFPME', 'description' => NULL],
            ['id' => 22, 'entitled' => 'ALBARAKA BANK - Al Baraka Bank', 'description' => NULL],
            ['id' => 23, 'entitled' => 'WIFAK Bank - Wifak Bank', 'description' => NULL],
            ['id' => 24, 'entitled' => 'NAIB Bank - North Africa International Bank', 'description' => NULL],
        ]);
    }
}
