<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    protected $table = 'alunos';

    protected $fillable = [
        'nome',
        'apelido',
        'nascimento',
        'celular',
        'email',
        'mae',
        'pai',
        'endereco',
        'cidade',
        'graduacao',
        'local',
        'saude',
        'user_id',       // ID do Docente/Mestre responsável
        'docente_nome',  // Nome textual cacheado do Docente
        'faltas'
    ];

    /**
     * Relacionamento: Um aluno pertence a um único professor/docente.
     */
    public function professor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relacionamento antigo mantido por compatibilidade.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}