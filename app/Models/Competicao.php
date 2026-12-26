<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competicao extends Model
{
    use HasFactory;

    // Define qual tabela este Model representa explicitamente para evitar erros de acentuação
    protected $table = 'competicoes';

    protected $fillable = [
        'nome',
        'data_evento',
        'local',
        'categoria_peso_idade',
        'regras_observacoes',
        'status',
    ];
}