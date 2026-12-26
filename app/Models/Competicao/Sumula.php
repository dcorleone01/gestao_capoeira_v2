<?php

namespace App\Models\Competicao;

use Illuminate\Database\Eloquent\Model;

class Sumula extends Model
{
    protected $table = 'comp_sumulas';

    protected $fillable = ['confronto_id', 'arbitro_id', 'volta', 'harmonia', 'tecnica', 'volume_jogo', 'observacoes'];

    public function confronto()
    {
        return $this->belongsTo(Confronto::class, 'confronto_id');
    }

    public function arbitro()
    {
        return $this->belongsTo(\App\Models\Arbitro::class, 'arbitro_id');
    }
}