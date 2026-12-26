<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presenca extends Model
{
    use HasFactory;

    protected $table = 'presencas';

    protected $fillable = [
        'diario_aula_id',
        'aluno_id',
        'status',
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }
}