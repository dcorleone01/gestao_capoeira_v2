<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Arbitro extends Authenticatable
{
    use HasFactory, Notifiable;

    /** @var string */
    protected $table = 'arbitros';

    /** @var array<int, string> */
    protected $fillable = [
        'nome',
        'apelido',
        'cpf',
        'celular',
        'graduacao',
        'unidade_origem',
        'email',
        'password',
        'ativo',
        'observacoes',
    ];

    /** @var array<int, string> */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'ativo' => 'boolean',
        ];
    }

    /**
     * Súmulas de competição registradas pelo árbitro.
     */
    public function sumulas(): HasMany
    {
        return $this->hasMany(Sumula::class, 'arbitro_id');
    }

    /**
     * Súmulas de confrontos registradas pelo árbitro.
     */
    public function compSumulas(): HasMany
    {
        return $this->hasMany(\App\Models\Competicao\Sumula::class, 'arbitro_id');
    }
}
