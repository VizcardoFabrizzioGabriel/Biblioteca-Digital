<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Libro;

class LibroSeeder extends Seeder
{
    public function run(): void
    {
        $libros = [
            [
                'titulo' => 'Dune',
                'autor' => 'Frank Herbert',
                'anio' => 1965,
                'precio' => 29.99,
                'portada' => null,
                'genero_id' => 1,
            ],
            [
                'titulo' => 'Neuromante',
                'autor' => 'William Gibson',
                'anio' => 1984,
                'precio' => 24.50,
                'portada' => null,
                'genero_id' => 1,
            ],
            [
                'titulo' => 'El Señor de los Anillos',
                'autor' => 'J.R.R. Tolkien',
                'anio' => 1954,
                'precio' => 35.00,
                'portada' => null,
                'genero_id' => 2,
            ],
            [
                'titulo' => 'Harry Potter y la Piedra Filosofal',
                'autor' => 'J.K. Rowling',
                'anio' => 1997,
                'precio' => 19.99,
                'portada' => null,
                'genero_id' => 2,
            ],
            [
                'titulo' => 'It',
                'autor' => 'Stephen King',
                'anio' => 1986,
                'precio' => 27.00,
                'portada' => null,
                'genero_id' => 3,
            ],
        ];

        foreach ($libros as $libro) {
            Libro::create($libro);
        }
    }
}