<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PClientCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('p_client_categories')->insert([
            ['id' => 1, 'entitled' => 'publique', 'description' => NULL],
            ['id' => 2, 'entitled' => 'société', 'description' => NULL],
            ['id' => 3, 'entitled' => 'grossiste', 'description' => NULL],
        ]);
    }
}
