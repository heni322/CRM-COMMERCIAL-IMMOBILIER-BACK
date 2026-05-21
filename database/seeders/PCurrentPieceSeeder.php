<?php

namespace Database\Seeders;

use App\Models\PCurrentPiece;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PCurrentPieceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $currentPieces = [
            [
                'format' => "COM00001",
                'table_nom' => "user",
                'type' => "commercial",
                'prefix' => "COM",
            ],
            [
                'format' => "ADM00001",
                'table_nom' => "user",
                'type' => "admin",
                'prefix' => "ADM",
            ],
            [
                'format' => "CLI00001",
                'table_nom' => "DClient",
                'type' => "client",
                'prefix' => "CLI",
            ],
            [
                'format' => "OFF00001",
                'table_nom' => "DDocumentHeader",
                'type' => "offre",
                'prefix' => "OFF",
            ],
            [
                'format' => "LRE00001",
                'table_nom' => "DDocumentHeader",
                'type' => "lettre",
                'prefix' => "LRE",
            ],
            [
                'format' => "PRO00001",
                'table_nom' => "DDocumentHeader",
                'type' => "promesse",
                'prefix' => "PRO",
            ],
            [
                'format' => "CON00001",
                'table_nom' => "DDocumentHeader",
                'type' => "contrat",
                'prefix' => "CON",
            ],
            [
                'format' => "REG00001",
                'table_nom' => "DReglement",
                'type' => "reglement",
                'prefix' => "REG",
            ],
            [
                'format' => "PRJ00001",
                'table_nom' => "DProject",
                'type' => "project",
                'prefix' => "PRJ",
            ],
            [
                'format' => "BIE00001",
                'table_nom' => "DProperty",
                'type' => "property",
                'prefix' => "BIE",
            ]
        ];

        foreach ($currentPieces as $currentPiece) {
            PCurrentPiece::create($currentPiece);
        }
    }
}
