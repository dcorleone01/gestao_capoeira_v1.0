<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiarioAula;
use Illuminate\Support\Facades\Auth;

class DiarioAulaController extends Controller
{
    /**
     * Lista os diários de aula. 
     */
    public function index()
    {
        if (auth()->user()->nivel === 'admin') {
            $diarios = DiarioAula::with('user')->orderBy('data_aula', 'desc')->get();
        } else {
            $diarios = DiarioAula::where('user_id', auth()->id())->orderBy('data_aula', 'desc')->get();
        }

        return view('diarios.index', compact('diarios'));
    }

    /**
     * Exibe o formulário de criação.
     */
    public function create()
    {
        return view('diarios.create');
    }

    /**
     * Processa a gravação do diário.
     */
    public function store(Request $request)
    {
        $request->validate([
            'data_aula'     => ['required', 'date'],
            'turma_unidade' => ['required', 'string', 'max:255'],
            'conteudo'      => ['required', 'string', 'max:255'],
            'total_alunos'  => ['required', 'integer', 'min:0'],
            'observacoes'   => ['nullable', 'string'],
        ]);

        DiarioAula::create([
            'user_id'       => auth()->id(),
            'data_aula'     => $request->data_aula,
            'turma_unidade' => $request->turma_unidade,
            'conteudo'      => $request->conteudo,
            'total_alunos'  => $request->total_alunos,
            'observacoes'   => $request->observacoes,
        ]);

        return redirect()->route('diarios.index')->with('status', 'Registro do diário saved com sucesso!');
    }

    /**
     * Visualiza os detalhes completos de um diário.
     */
    public function show($id)
    {
        $diario = DiarioAula::with('user')->findOrFail($id);
        return view('diarios.show', compact('diario'));
    }

    /**
     * Exibe o formulário de edição de um diário.
     */
    public function edit($id)
    {
        $diario = DiarioAula::findOrFail($id);
        
        if (auth()->user()->nivel !== 'admin' && $diario->user_id !== auth()->id()) {
            return redirect()->route('diarios.index')->with('error', 'Você não tem permissão para editar este registro.');
        }

        return view('diarios.edit', compact('diario'));
    }

    /**
     * Processa a atualização do diário.
     */
    public function update(Request $request, $id)
    {
        $diario = DiarioAula::findOrFail($id);

        if (auth()->user()->nivel !== 'admin' && $diario->user_id !== auth()->id()) {
            return redirect()->route('diarios.index')->with('error', 'Acesso negado.');
        }

        $request->validate([
            'data_aula'     => ['required', 'date'],
            'turma_unidade' => ['required', 'string', 'max:255'],
            'conteudo'      => ['required', 'string', 'max:255'],
            'total_alunos'  => ['required', 'integer', 'min:0'],
            'observacoes'   => ['nullable', 'string'],
        ]);

        $diario->update($request->all());

        return redirect()->route('diarios.index')->with('status', 'Registro atualizado com sucesso!');
    }

    /**
     * Remove o registro do diário.
     */
    public function destroy($id)
    {
        $diario = DiarioAula::findOrFail($id);

        if (auth()->user()->nivel !== 'admin' && $diario->user_id !== auth()->id()) {
            return redirect()->route('diarios.index')->with('error', 'Acesso negado.');
        }

        $diario->delete();

        return redirect()->route('diarios.index')->with('status', 'Registro removido do diário com sucesso.');
    }

        /**
     * Gera a versão de impressão em papel A4 do diário de aula.
     */
    public function imprimir($id)
    {
        $diario = DiarioAula::with('user')->findOrFail($id);
        return view('diarios.print', compact('diario'));
    }
} // <-- Certifique-se de que esta última chave fecha o arquivo!