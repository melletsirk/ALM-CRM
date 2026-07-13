<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Carlos Mendoza',
                'email'    => 'gerente@almlogistic.pe',
                'password' => Hash::make('password'),
                'role'     => 'gerente',
            ],
            [
                'name'     => 'Ana Torres',
                'email'    => 'operaciones@almlogistic.pe',
                'password' => Hash::make('password'),
                'role'     => 'operaciones',
            ],
            [
                'name'     => 'Luis Quispe',
                'email'    => 'administracion@almlogistic.pe',
                'password' => Hash::make('password'),
                'role'     => 'administracion',
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }
    }
}
