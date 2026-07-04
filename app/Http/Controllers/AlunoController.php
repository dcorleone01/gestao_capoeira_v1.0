<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno; // <-- CORREÇÃO: Importação vital para não quebrar os métodos abaixo
use Illuminate\Support\Facades\Auth;

class AlunoController extends Controller
{
    public function index()
    {
        $alunos = Aluno::orderBy('nome', 'asc')->get();
        return view('alunos.index', compact('alunos'));
    }

    public function create()
    {
        return view('alunos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'       => ['required', 'string', 'max:255'],
            'apelido'    => ['nullable', 'string', 'max:255'],
            'nascimento' => ['required', 'date'],
            'celular'    => ['required', 'string', 'max:20'],
            'email'      => ['nullable', 'email', 'max:255'],
            'mae'        => ['required', 'string', 'max:255'],
            'pai'        => ['nullable', 'string', 'max:255'],
            'endereco'   => ['required', 'string', 'max:255'],
            'cidade'     => ['required', 'string', 'max:255'],
            'graduacao'  => ['required', 'string'],
            'local'      => ['required', 'string', 'max:255'],
            'saude'      => ['nullable', 'string'],
        ]);

        $usuarioLogado = Auth::user();

        Aluno::create([
            'nome'          => $request->nome,
            'apelido'       => $request->apelido,
            'nascimento'    => $request->nascimento,
            'celular'       => $request->celular,
            'email'         => $request->email,
            'mae'           => $request->mae,
            'pai'           => $request->pai,
            'endereco'      => $request->endereco,
            'cidade'        => $request->cidade,
            'graduacao'     => $request->graduacao,
            'local'         => $request->local,
            'saude'         => $request->saude,
            'user_id'       => $usuarioLogado->id,
            'docente_nome'  => $usuarioLogado->name,
        ]);

        return redirect()->route('alunos.index')->with('status', 'Aluno cadastrado com sucesso!');
    }

    /**
     * Exibe a ficha detalhada do aluno (Visualizar).
     */
    public function show($id)
    {
        $aluno = Aluno::findOrFail($id);
        return view('alunos.show', compact('aluno'));
    }

    /**
     * Exibe o formulário de edição com os dados preenchidos.
     */
    public function edit($id)
    {
        $aluno = Aluno::findOrFail($id);
        return view('alunos.edit', compact('aluno'));
    }

    /**
     * Processa a atualização dos dados do aluno.
     */
    public function update(Request $request, $id)
    {
        $aluno = Aluno::findOrFail($id);

        $request->validate([
            'nome'       => ['required', 'string', 'max:255'],
            'apelido'    => ['nullable', 'string', 'max:255'],
            'nascimento' => ['required', 'date'],
            'celular'    => ['required', 'string', 'max:20'],
            'email'      => ['nullable', 'email', 'max:255'],
            'mae'        => ['required', 'string', 'max:255'],
            'pai'        => ['nullable', 'string', 'max:255'],
            'endereco'   => ['required', 'string', 'max:255'],
            'cidade'     => ['required', 'string', 'max:255'],
            'graduacao'  => ['required', 'string'],
            'local'      => ['required', 'string', 'max:255'],
            'saude'      => ['nullable', 'string'],
        ]);

        $aluno->update($request->all());

        return redirect()->route('alunos.index')->with('status', 'Ficha do aluno atualizada com sucesso!');
    }

    /**
     * Redireciona para o layout de impressão limpo.
     */
    public function imprimir($id)
    {
        $aluno = Aluno::findOrFail($id);
        return view('alunos.print', compact('aluno'));
    }
}