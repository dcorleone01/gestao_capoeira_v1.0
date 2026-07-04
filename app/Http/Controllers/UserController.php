<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

        /**
     * Exibe o formulário de criação de novo usuário.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Processa a gravação do novo usuário utilizando o formulário atualizado.
     */
    public function store(Request $request)
    {
        // Validação robusta (incluindo a confirmação de senha nativa do Laravel)
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nivel'    => ['required', 'string', 'in:admin,docente,aluno'], // Garante que venha uma das opções válidas
            'password' => ['required', 'string', 'min:6', 'confirmed'], // 'confirmed' exige o campo password_confirmation
        ], [
            // Mensagens personalizadas amigáveis
            'password.confirmed' => 'As senhas informadas não coincidem.',
            'email.unique'       => 'Este e-mail já está cadastrado no sistema.',
        ]);

        // Gravação no Banco de Dados
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'nivel'    => $request->nivel, // Caso queira salvar o nível de permissão
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('usuarios.index')->with('status', 'Novo usuário cadastrado com sucesso!');
    }

    /**
     * Lista todos os usuários.
     */
    public function index()
    {
        $usuarios = User::orderBy('name', 'asc')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Visualiza os detalhes do usuário.
     */
    public function show($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Formulário de edição.
     */
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Salva as alterações.
     */
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'password' => ['nullable', 'string', 'min:6'], // Senha opcional ao editar
        ]);

        $usuario->name = $request->name;
        $usuario->email = $request->email;

        // Só atualiza a senha se ela for preenchida no formulário
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        return redirect()->route('usuarios.index')->with('status', 'Usuário atualizado com sucesso!');
    }

    /**
     * Exclui o usuário do sistema.
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        
        // Evita que o usuário logado exclua a si mesmo por acidente
        if (auth()->id() == $usuario->id) {
            return redirect()->route('usuarios.index')->with('error', 'Você não pode excluir sua própria conta enquanto estiver logado!');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('status', 'Usuário removido do sistema com sucesso.');
    }
}