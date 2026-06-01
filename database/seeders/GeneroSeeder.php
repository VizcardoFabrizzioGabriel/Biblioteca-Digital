<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genero;

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        $generos = [
            [
                'nombre' => 'Ciencia Ficción',
                'descripcion' => 'Narrativas futuristas, tecnología avanzada y mundos alternativos.',
            ],
            [
                'nombre' => 'Fantasía',
                'descripcion' => 'Magia, criaturas míticas y reinos imaginarios.',
            ],
            [
                'nombre' => 'Terror',
                'descripcion' => 'Suspenso, miedo y atmósferas inquietantes.',
            ],
        ];

        foreach ($generos as $genero) {
            Genero::create($genero);
        }
    }
}