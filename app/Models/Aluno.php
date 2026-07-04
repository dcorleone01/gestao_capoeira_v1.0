<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    // Define o nome correto da tabela no banco
    protected $table = 'alunos';

    // Lista de campos que o formulário tem permissão para preencher (Mass Assignment)
    protected $fillable = [
        'nome',
        'apelido',
        'nascimento',
        'celular',
        'email',
        'mae',
        'pai',
        'endereco',
        'cidade',
        'graduacao',
        'local',
        'saude',
        'user_id',
        'docente_nome'
    ];

    /**
     * Relacionamento: Um aluno pertence a um usuário (docente/admin) que o cadastrou.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}