<?php

namespace Database\Factories;

use App\Models\Arbitro;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Arbitro>
 */
class ArbitroFactory extends Factory
{
    protected $model = Arbitro::class;

    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'apelido' => fake()->firstName(),
            'cpf' => fake()->numerify('###.###.###-##'),
            'celular' => fake()->numerify('(##) 9####-####'),
            'graduacao' => fake()->randomElement(['Mestre', 'Contramestre', 'Professor', 'Instrutor']),
            'unidade_origem' => fake()->city(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('12345678'),
            'ativo' => true,
            'observacoes' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the referee is inactive.
     */
    public function inativo(): static
    {
        return $this->state(fn (array $attributes) => [
            'ativo' => false,
        ]);
    }
}
