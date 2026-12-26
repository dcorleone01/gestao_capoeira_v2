<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscricao extends Model
{
    use HasFactory;

    // Força o Laravel a usar a tabela 'inscricoes' em vez de tentar 'inscricaos'
    protected $table = 'inscricoes';

    protected $fillable = [
        'competicao_id',
        'user_id',
    ];
}