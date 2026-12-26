<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vivencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo_midia',
        'categoria',
        'link_externo',
        'arquivo_path',
        'publico_alvo',
        'conteudo_texto',
        'status',
    ];
}