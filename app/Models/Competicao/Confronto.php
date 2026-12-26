<?php

namespace App\Models\Competicao;

use Illuminate\Database\Eloquent\Model;

class Confronto extends Model
{
    protected $table = 'comp_confrontos';

    protected $fillable = ['categoria_id', 'c1_id', 'c2_id', 'fase'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function atleta1()
    {
        return $this->belongsTo(Atleta::class, 'c1_id');
    }

    public function atleta2()
    {
        return $this->belongsTo(Atleta::class, 'c2_id');
    }

    public function sumulas()
    {
        return $this->hasMany(Sumula::class, 'confronto_id');
    }
}