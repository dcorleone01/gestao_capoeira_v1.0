<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Docente;

class DocenteController extends Controller
{
    public function index()
    {
        $docentes = Docente::orderBy('nome', 'asc')->get();
        return view('docentes.index', compact('docentes'));
    }

    public function create()
    {
        return view('docentes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'                => ['required', 'string', 'max:255'],
            'apelido'             => ['nullable', 'string', 'max:255'],
            'nascimento'          => ['required', 'date'],
            'celular'             => ['required', 'string', 'max:20'],
            'email'               => ['nullable', 'email', 'max:255'],
            'graduacao'           => ['required', 'string'],
            'unidade_responsavel' => ['required', 'string', 'max:255'],
            'tempo_pratica'       => ['nullable', 'string', 'max:50'],
            'observacoes'         => ['nullable', 'string'],
        ]);

        Docente::create($request->all());

        return redirect()->route('docentes.index')->with('status', 'Docente cadastrado com sucesso!');
    }

        /**
     * Exibe a ficha detalhada do docente.
     */
    public function show($id)
    {
        $docente = Docente::findOrFail($id);
        return view('docentes.show', compact('docente'));
    }

    /**
     * Exibe o formulário de edição com os dados preenchidos.
     */
    public function edit($id)
    {
        $docente = Docente::findOrFail($id);
        return view('docentes.edit', compact('docente'));
    }

    /**
     * Processa a atualização dos dados do docente.
     */
    public function update(Request $request, $id)
    {
        $docente = Docente::findOrFail($id);

        $request->validate([
            'nome'                => ['required', 'string', 'max:255'],
            'apelido'             => ['nullable', 'string', 'max:255'],
            'nascimento'          => ['required', 'date'],
            'celular'             => ['required', 'string', 'max:20'],
            'email'               => ['nullable', 'email', 'max:255'],
            'graduacao'           => ['required', 'string'],
            'unidade_responsavel' => ['required', 'string', 'max:255'],
            'tempo_pratica'       => ['nullable', 'string', 'max:50'],
            'observacoes'         => ['nullable', 'string'],
        ]);

        $docente->update($request->all());

        return redirect()->route('docentes.index')->with('status', 'Ficha do docente atualizada com sucesso!');
    }

    /**
     * Abre o layout de impressão limpo para papel A4.
     */
    public function imprimir($id)
    {
        $docente = Docente::findOrFail($id);
        return view('docentes.print', compact('docente'));
    }

}