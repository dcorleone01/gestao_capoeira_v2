<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competidor extends Model
{
    use HasFactory;

    protected $table = 'competidores';

    protected $fillable = [
        'competicao_id',
        'user_id',
        'apelido_capoeira',
        'graduacao_atual',
        'academia_filial',
        'categoria_inscrita',
    ];

    // Relacionamentos básicos
    public function competicao() {
        return $this->belongsTo(Competicao::class, 'competicao_id');
    }

    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }
}