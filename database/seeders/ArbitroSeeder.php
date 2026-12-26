<?php

namespace Database\Seeders;

use App\Models\Arbitro;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ArbitroSeeder extends Seeder
{
    public function run(): void
    {
        Arbitro::firstOrCreate(
            ['email' => 'arbitro@berimbau.com'],
            [
                'nome' => 'Mestre Árbitro Oficial',
                'apelido' => 'Árbitro 01',
                'graduacao' => 'Mestre',
                'unidade_origem' => 'Federação Central',
                'password' => Hash::make('12345678'),
                'ativo' => true,
            ]
        );
    }
}
