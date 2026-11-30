<?php

namespace Database\Factories;

use App\Models\Docente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Docente>
 */
class DocenteFactory extends Factory
{
    protected $model = Docente::class;

    public function definition(): array
    {
        return [
            'nombres' => $this->faker->firstName(),
            'apellidos' => $this->faker->lastName().' '.$this->faker->lastName(),
            'ci' => (string) $this->faker->unique()->numberBetween(1000000, 9999999),
            'codigo_docente' => (string) $this->faker->unique()->numberBetween(1000, 9999),
            'carrera' => 'Ingeniería Informática',
            'celular' => '7'.$this->faker->numerify('#######'),
            'direccion' => $this->faker->address(),
            'email' => $this->faker->unique()->safeEmail(),
            'estado' => 'activo',
        ];
    }
}
