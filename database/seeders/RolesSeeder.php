<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;


class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'guard_name' => 'web',
                'display_name' => 'Admin',
            ],
            [
                'name' => 'user',
                'guard_name' => 'web',
                'display_name' => 'Utilisateur',
            ],
            [
                'name' => 'commercial',
                'guard_name' => 'web',
                'display_name' => 'Commerciale',
            ],
            [
                'name' => 'client',
                'guard_name' => 'web',
                'display_name' => 'Client',
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
