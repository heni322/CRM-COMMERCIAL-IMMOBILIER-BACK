<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\PAppointmentType;
use App\Models\PBankList;
use App\Models\PClientCategory;
use App\Models\PClientType;
use App\Models\PClientTypePeople;
use App\Models\PCurrentPiece;
use App\Models\PPreference;
use App\Models\PState;
use Illuminate\Database\Seeder;
use Spatie\Permission\Contracts\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            PResourceSeeder::class,
            PAppointmentTypeSeeder::class,
            PBankListSeeder::class,
            PClientCategorySeeder::class,
            PClientTypePeopleSeeder::class,
            PClientTypeSeeder::class,
            PCurrentPieceSeeder::class,
            PDocumentHeaderTypeSeeder::class,
            PDocumentStepSeeder::class,
            PermissionSeeder::class,
            PFeeSeeder::class,
            PNatureSeeder::class,
            PPreferenceSeeder::class,
            PPropertyTypeSeeder::class,
            PStateSeeder::class,
            PTypeEcheanceSeeder::class,
            PUsageTypeSeeder::class,
            RolesSeeder::class,
            UserSeeder::class,
            PPieceSeeder::class,
            PTVASeeder::class,
            // Project data (must run AFTER PStateSeeder, PPropertyTypeSeeder, PUsageTypeSeeder)
            GalaxieIIProjectSeeder::class,
        ]);
    }
}
