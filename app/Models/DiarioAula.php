<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiarioAula extends Model
{
    use HasFactory;

    protected $table = 'diario_aulas';

    protected $fillable = [
        'user_id',
        'data_aula',
        'turma_unidade',
        'conteudo',
        'total_alunos',
        'observacoes'
    ];

    // Relacionamento para saber qual usuário postou o diário
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}