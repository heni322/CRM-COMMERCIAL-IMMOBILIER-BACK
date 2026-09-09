<?php

namespace Database\Seeders;

use App\Models\PState;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            [
                'state' => 1,
                'entitled' => 'Activé',
                'description' => 'Utilisateur activé',
                'model' => 'User',
                'color' => 'success',
                'icon' => 'mdi-account-check',
            ],
            [
                'state' => 0,
                'entitled' => 'Désactivé',
                'description' => 'Utilisateur désactivé',
                'model' => 'User',
                'color' => 'error',
                'icon' => 'mdi-account-off',
            ],
            [
                'state' => 2,
                'entitled' => 'Disponible',
                'description' => 'Residence disponible',
                'model' => 'Project',
                'color' => 'primary',
                'icon' => 'bi:house-check',
            ],
            [
                'state' => 3,
                'entitled' => 'Non Disponible',
                'description' => 'Residence non disponible',
                'model' => 'Project',
                'color' => 'error',
                'icon' => 'bi:house-slash',
            ],
            [
                'state' => 4,
                'entitled' => 'Disponible',
                'description' => 'Bien disponible',
                'model' => 'Property',
                'color' => 'secondary',
            ],
            [
                'state' => 5,
                'entitled' => 'Reservé',
                'description' => 'Bien reservé',
                'model' => 'Property',
                'color' => 'secondary',
            ],
            [
                'state' => 6,
                'entitled' => 'Vendu',
                'description' => 'Bien vendu',
                'model' => 'Property',
                'color' => 'warning',
            ],
            [
                'state' => 7,
                'entitled' => 'Saisie',
                'description' => 'Document saisie',
                'model' => 'DDocumentHeader',
                'color' => 'warning',
                'icon' => 'mdi-pencil',
            ],
            [
                'state' => 8,
                'entitled' => 'Validée',
                'description' => 'Document validé',
                'model' => 'DDocumentHeader',
                'color' => 'success',
                'icon' => 'mdi-check',
            ],
            [
                'state' => 9,
                'entitled' => 'Annulé',
                'description' => 'Document annulé',
                'model' => 'DDocumentHeader',
                'color' => 'error',
                'icon' => 'mdi-close',
            ],
            [
                'state' => 10,
                'entitled' => 'Nouveau',
                'description' => 'Nouvelle rendez-vous',
                'model' => 'DOpointment',
                'color' => 'primary',
            ],
            [
                'state' => 11,
                'entitled' => 'Terminer',
                'description' => 'Rendez-vous terminée',
                'model' => 'DOpointment',
                'color' => 'success',
            ],
            [
                'state' => 12,
                'entitled' => 'Annuler',
                'description' => 'Rendez-vous annulée',
                'model' => 'DOpointment',
                'color' => 'warning',
            ],
        ];

        foreach ($states as $state) {
            PState::create($state);
        }
    }
}
