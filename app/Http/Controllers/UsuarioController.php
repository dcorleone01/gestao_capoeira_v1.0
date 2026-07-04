<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // Exibe a tela do formulário de cadastro
    public function create()
    {
        return view('usuarios.create');
    }

    // Processa os dados e salva no banco de dados
    public function store(Request $request)
    {
        // Validação dos dados que vêm do formulário
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'], // Exige campo password_confirmation
            'nivel' => ['required', 'string', 'in:admin,docente,aluno'], // Restringe aos 3 perfis
        ]);

        // Cria o usuário com a senha criptografada de forma segura usando Hash::make
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nivel' => $request->nivel,
        ]);

        // Redireciona de volta para o dashboard com uma mensagem de sucesso
        return redirect()->route('dashboard')->with('status', 'Usuário cadastrado com sucesso!');
    }
}