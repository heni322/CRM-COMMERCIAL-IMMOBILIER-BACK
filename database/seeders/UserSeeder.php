<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create menu items
        // $menus = Menu::all();

        $users = [
            [
                'reference' => 'ADM00001',
                'name' => 'admin',
                'state' => 1,
                'email' => 'admin@vaerdia.com',
                'password' => Hash::make('12345678'),
                'phone_number_1' => '53543543',
                'auth' => 1,
                'reference' => 'COM00001'
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);
            $user->assignRole($userData['name']);
        }
    }
}
