<?php

namespace App\Models\Competicao;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'comp_categorias'; // Adicione esta linha
    protected $fillable = ['nome', 'ano_base', 'sexo', 'graduacao_minima', 'graduacao_maxima'];
}