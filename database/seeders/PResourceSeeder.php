<?php

namespace Database\Seeders;

use App\Models\PResource;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resources = [
            [
                'en' => 'collaborators',
                'fr' => 'collaborateurs',
            ],
            [
                'en' => 'commercial',
                'fr' => 'commerciale',
            ],
            [
                'en' => 'clients',
                'fr' => 'clients'
            ],
            [
                'en' => 'projects',
                'fr' => 'projets'
            ],
            [
                'en' => 'opportunities',
                'fr' => 'opportunités'
            ],
            [
                'en' => 'contracts',
                'fr' => 'contracts'
            ],
            [
                'en' => 'properties',
                'fr' => 'biens'
            ],
            [
                'en' => 'blocs',
                'fr' => 'blocs'
            ],
            [
                'en' => 'meetings',
                'fr' => 'rendez-vous'
            ],
            [
                'en' => 'states',
                'fr' => 'status'
            ],
            [
                'en' => 'documents',
                'fr' => 'documents'
            ]
        ];
        foreach ($resources as $resource) {
            PResource::firstOrCreate(['entitled' => $resource['en'], 'local' => $resource['fr']]);
        }
    }
}
