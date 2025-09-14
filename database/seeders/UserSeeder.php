<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'rut' => '12345678-9',
            'nombre' => 'admin',
            'apellido' => 'sistema',
            'email' => 'admin.sistema@ventasfix.cl',
            'password' => bcrypt('password123'),
        ]);
    }
}
