<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // Criando o usuário Administrador
        User::firstOrCreate(
            ['email' => 'admin@berimbau.com'],
            [
                'name' => 'Diego César (Admin)',
                'password' => Hash::make('12345678'), // Senha criptografada com segurança
                'nivel' => 'admin',
            ]
        );

        // Criando um usuário Docente (Professor/Mestre)
        User::firstOrCreate(
            ['email' => 'docente@berimbau.com'],
            [
                'name' => 'Mestre Capoeira',
                'password' => Hash::make('12345678'),
                'nivel' => 'docente',
            ]
        );
    }
}