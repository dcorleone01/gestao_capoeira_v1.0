<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Aluno;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Pega o usuário que acabou de fazer login
        $usuario = Auth::user();

        // Aplica a regra baseada no nível de acesso do usuário
        if ($usuario->nivel === 'admin') {
            // O Administrador vê o total global do sistema
            $totalAlunos = Aluno::count();
            $totalMestres = User::where('nivel', 'docente')->count();
        } else {
            // O Docente usa o relacionamento que criamos no Passo 2 
            // Ele conta apenas os alunos vinculados ao ID dele
            $totalAlunos = Aluno::where('user_id', $usuario->id)->count();
            $totalMestres = 1; 
        }

        // Organiza os dados reais para enviar para a View (tela)
        $dadosGerais = [
            'totalAlunos' => $totalAlunos,
            'totalMestres' => $totalMestres,
            'proximasGraduacoes' => 0 // Fica pronto para futuras expansões
        ];

        return view('dashboard', compact('usuario', 'dadosGerais'));
    }
}