<?php

namespace App\Models\Competicao;

use Illuminate\Database\Eloquent\Model;

class Atleta extends Model
{
    protected $table = 'comp_atletas'; // Adicione esta linha
    protected $fillable = ['nome', 'data_nascimento', 'graduacao', 'cts_origem'];
}