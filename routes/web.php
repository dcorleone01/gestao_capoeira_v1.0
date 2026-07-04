<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\DiarioAulaController;

/* |--------------------------------------------------------------------------
| Rotas Públicas (Acessíveis sem login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login'); 
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/* |--------------------------------------------------------------------------
| Rotas Protegidas (Apenas usuários autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Painel Principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestão de Alunos
    Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
    Route::get('/alunos/novo', [AlunoController::class, 'create'])->name('alunos.create');
    Route::post('/alunos/salvar', [AlunoController::class, 'store'])->name('alunos.store');
    Route::delete('/alunos/{id}', [AlunoController::class, 'destroy'])->name('alunos.destroy');
    
    // Rotas de Gestão de Docentes
    Route::get('/docentes', [DocenteController::class, 'index'])->name('docentes.index');
    Route::get('/docentes/novo', [DocenteController::class, 'create'])->name('docentes.create');
    Route::post('/docentes/salvar', [DocenteController::class, 'store'])->name('docentes.store');

    // Visualizar, Editar, Atualizar e Imprimir Docentes
    Route::get('/docentes/{id}', [DocenteController::class, 'show'])->name('docentes.show');
    Route::get('/docentes/{id}/editar', [DocenteController::class, 'edit'])->name('docentes.edit');
    Route::put('/docentes/{id}/atualizar', [DocenteController::class, 'update'])->name('docentes.update');
    Route::get('/docentes/{id}/imprimir', [DocenteController::class, 'imprimir'])->name('docentes.imprimir');

    // Rotas de Visualização e Edição
    Route::get('/alunos/{id}', [AlunoController::class, 'show'])->name('alunos.show');
    Route::get('/alunos/{id}/editar', [AlunoController::class, 'edit'])->name('alunos.edit');
    Route::put('/alunos/{id}/atualizar', [AlunoController::class, 'update'])->name('alunos.update');

    // Rota de Impressão (Ficha em PDF)
    Route::get('/alunos/{id}/imprimir', [AlunoController::class, 'imprimir'])->name('alunos.imprimir');
    
    // Cadastro de Usuários / Perfis (Novo)
    Route::get('/usuarios/novo', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios/salvar', [UsuarioController::class, 'store'])->name('usuarios.store');
    
    // Rotas de Gestão de Usuários
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/{id}', [UserController::class, 'show'])->name('usuarios.show');
    Route::get('/usuarios/{id}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}/atualizar', [UserController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}/excluir', [UserController::class, 'destroy'])->name('usuarios.destroy');
    Route::get('/usuarios/novo', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios/salvar', [UserController::class, 'store'])->name('usuarios.store');

    // Rotas do Diário de Aula
    Route::get('/diarios', [DiarioAulaController::class, 'index'])->name('diarios.index');
    Route::get('/diarios/novo', [DiarioAulaController::class, 'create'])->name('diarios.create');
    Route::post('/diarios/salvar', [DiarioAulaController::class, 'store'])->name('diarios.store');
    // Novas rotas para Ver, Editar e Deletar Diários
    Route::get('/diarios/{id}', [DiarioAulaController::class, 'show'])->name('diarios.show');
    Route::get('/diarios/{id}/editar', [DiarioAulaController::class, 'edit'])->name('diarios.edit');
    Route::put('/diarios/{id}/atualizar', [DiarioAulaController::class, 'update'])->name('diarios.update');
    Route::get('/diarios/{id}/imprimir', [DiarioAulaController::class, 'imprimir'])->name('diarios.imprimir');
    Route::delete('/diarios/{id}/excluir', [DiarioAulaController::class, 'destroy'])->name('diarios.destroy');
    
});