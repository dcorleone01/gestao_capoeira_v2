<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sumula extends Model
{
    protected $table = 'sumulas';
    protected $fillable = [
        'competicao_id', 'jogo_id', 'categoria', 'fase', 'volta',
        'c1_id', 'c1_tecnica', 'c1_ritmo', 'c1_uniforme', 'c1_media',
        'c2_id', 'c2_tecnica', 'c2_ritmo', 'c2_uniforme', 'c2_media',
        'observacoes_arbitro', 'user_id', 'arbitro_id',
    ];

    public function arbitro()
    {
        return $this->belongsTo(Arbitro::class, 'arbitro_id');
    }

    protected static function booted()
    {
        static::creating(function ($sumula) {
            // Média simples. Se for W.O. (notas 0), a média será 0.
            $sumula->c1_media = ($sumula->c1_tecnica + $sumula->c1_ritmo + $sumula->c1_uniforme) / 3;
            $sumula->c2_media = ($sumula->c2_tecnica + $sumula->c2_ritmo + $sumula->c2_uniforme) / 3;
        });
    }
}