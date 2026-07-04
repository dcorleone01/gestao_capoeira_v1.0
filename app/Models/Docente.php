<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $table = 'docentes';

    protected $fillable = [
        'user_id',
        'nome',
        'apelido',
        'nascimento',
        'celular',
        'email',
        'graduacao',
        'tempo_pratica',
        'unidade_responsavel',
        'observacoes'
    ];
}