<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //User table
        DB::table('users')->insert(
            [
                
                [
                    'id' => 1,
                    'username' => 'usuario',
                    'name' => 'usuario',
                    'surname' => 'prueba',
                    'email' => 'user@gmail.com',
                    'password' => '$2y$10$I40LpaTPEUnrYPHn0qzK4eaDkv8jEIWG823NkLJV0Z5pKbvj/qCMy',
                    'role' => 'user'
                ],
                [
                    'id' => 2,
                    'username' => 'admin',
                    'name' => 'Esther',
                    'surname' => 'Espejo',
                    'email' => 'estherespejo.luc@gmail.com',
                    'password' => '$2y$10$pxufKA0JYBRLFeqElyNlo./5QyW22XZ6stjcFizdZY04OxnJYcFuq',
                    'role' => 'admin'
                ],
                [
                    'id' => 3,
                    'username' => 'Laura',
                    'name' => 'Laura',
                    'surname' => 'Dugo',
                    'email' => 'laura@mail.com',
                    'password' => '$2y$10$0e2Xg7wzjTdTGv7kx1Mly.aVvJnTdtFiVCH.4UJETsOQEEqf7z1XW',
                    'role' => 'user'
                ],
                [
                    'id' => 4,
                    'username' => 'Carlos',
                    'name' => 'Carlos',
                    'surname' => 'Dugo',
                    'email' => 'carlos@mail.com',
                    'password' => '$2y$10$BrQSv4Yx2G/DmQFvQDrB0euyWn58bkwgqAOHjBdIjCJiF7aawU1Ka',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 5,
                    'username' => 'Salvi',
                    'name' => 'Salvi',
                    'surname' => 'Espejo',
                    'email' => 'salvi@gmail.com',
                    'password' => '$2y$10$GumJhMGqszLMKBQqLcjl1.wQV8l/w9tCpt92bOm43csnNIvcCC14m',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 6,
                    'username' => 'Alicia',
                    'name' => 'Alicia',
                    'surname' => 'Lucena',
                    'email' => 'alicia@gmail.com',
                    'password' => '$2y$10$WU6mub2OwhYOuZyZZs/h8OzFKRduecEsrRlYhp7AJw//9Fx7WTfMm',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 7,
                    'username' => 'Rocio',
                    'name' => 'Rocio',
                    'surname' => 'Rovira',
                    'email' => 'rocio@mail.com',
                    'password' => '$2y$10$y1U05qsoqoyKiqqHgqBFueNbABgmKJyupxqCGDx3OdAGEtI0gtr8a',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 8,
                    'username' => 'Manuel',
                    'name' => 'Manuel',
                    'surname' => 'Rovira',
                    'email' => 'manuel@mail.com',
                    'password' => '$2y$10$EuXIupGvUGMRs76RUSQhz.aA5dRg6/9l3y0ypkU89Zbm0CMASq9TW',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 9,
                    'username' => 'Eva',
                    'name' => 'Eva',
                    'surname' => 'García',
                    'email' => 'eva@mail.com',
                    'password' => '$2y$10$xdzkJP0TJejUkKj7U76FYuO9XM26oH3zCSy/MfJ20pnviXc/jKTse',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 10,
                    'username' => 'Ana',
                    'name' => 'Ana',
                    'surname' => 'Flores',
                    'email' => 'ana@mail.com',
                    'password' => '$2y$10$URKP0Xr0xMHBSKBE.UtJ4uRAgWoDtYv.lATy2xUwLvv7vmEFhOmYK',
                    'role' => 'user'
                ]
                ,
                [
                    'id' => 11,
                    'username' => 'Miguel',
                    'name' => 'Miguel',
                    'surname' => 'Espejo',
                    'email' => 'miguel@mail.com',
                    'password' => '$2y$10$zFy3tyO3WAFQ6zJ0JJOJCu4Ox7X/MdjqXD0sYMzn1NriZRcbbQmjS',
                    'role' => 'user'
                ]


            ]);
    }
}
