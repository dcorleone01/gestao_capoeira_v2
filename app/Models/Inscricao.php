<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscricao extends Model
{
    use HasFactory;

    /** @var string */
    protected $table = 'inscricoes';

    /** @var array<int, string> */
    protected $fillable = [
        'competicao_id',
        'user_id',
    ];

    public function competicao()
    {
        return $this->belongsTo(Competicao::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
