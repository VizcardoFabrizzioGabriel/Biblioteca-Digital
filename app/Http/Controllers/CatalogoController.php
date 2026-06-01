<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        $libros = Libro::with('genero')->paginate(12);
        return view('catalogo.index', compact('libros'));
    }

    public function show(Libro $libro)
    {
        return view('catalogo.show', compact('libro'));
    }
}