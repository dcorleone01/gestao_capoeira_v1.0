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
        User::create([
            'name' => 'Diego César (Admin)',
            'email' => 'admin@berimbau.com',
            'password' => Hash::make('12345678'), // Senha criptografada com segurança
            'nivel' => 'admin',
        ]);

        // Criando um usuário Docente (Professor/Mestre)
        User::create([
            'name' => 'Mestre Capoeira',
            'email' => 'docente@berimbau.com',
            'password' => Hash::make('12345678'),
            'nivel' => 'docente',
        ]);
    }
}