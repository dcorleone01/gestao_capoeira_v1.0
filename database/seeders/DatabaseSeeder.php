<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Chama o semeador que cria os usuários Admin e Docente do Berimbau
        $this->call(UsuarioSeeder::class);
    }
}