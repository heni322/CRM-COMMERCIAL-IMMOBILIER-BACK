<?php

namespace Database\Seeders;

use App\Models\PResource;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            'view',
            'create',
            'edit',
            'delete',
            'validate',
            'generate'
        ];
        $resources = PResource::all();
        foreach ($resources as $resource) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(
                    ['name' => $permission . ' ' . $resource->entitled]
                );
            }
        }
    }
}
