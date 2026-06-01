<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genero;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('genero')->paginate(10);
        return view('admin.libros.index', compact('libros'));
    }

    public function create()
    {
        $generos = Genero::all();
        return view('admin.libros.create', compact('generos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|min:2|max:200',
            'autor' => 'required|string|min:2|max:150',
            'anio' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'precio' => 'required|numeric|min:0',
            'genero_id' => 'required|exists:generos,id',
            'portada' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.min' => 'El título debe tener al menos 2 caracteres.',
            'autor.required' => 'El autor es obligatorio.',
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'genero_id.required' => 'Debes seleccionar un género.',
            'genero_id.exists' => 'El género seleccionado no existe.',
            'portada.image' => 'El archivo debe ser una imagen.',
            'portada.mimes' => 'La imagen debe ser JPG, JPEG, PNG o GIF.',
            'portada.max' => 'La imagen no puede pesar más de 2MB.',
        ]);

        $data = $request->except('portada');

        if ($request->hasFile('portada')) {
            $file = $request->file('portada');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/portadas'), $filename);
            $data['portada'] = $filename;
        }

        Libro::create($data);

        return redirect()->route('admin.libros.index')->with('success', 'Libro creado correctamente.');
    }

    public function show(Libro $libro)
    {
        return view('admin.libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $generos = Genero::all();
        return view('admin.libros.edit', compact('libro', 'generos'));
    }

    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'titulo' => 'required|string|min:2|max:200',
            'autor' => 'required|string|min:2|max:150',
            'anio' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'precio' => 'required|numeric|min:0',
            'genero_id' => 'required|exists:generos,id',
            'portada' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'autor.required' => 'El autor es obligatorio.',
            'anio.required' => 'El año es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'genero_id.required' => 'Debes seleccionar un género.',
            'portada.image' => 'El archivo debe ser una imagen.',
            'portada.mimes' => 'La imagen debe ser JPG, JPEG, PNG o GIF.',
            'portada.max' => 'La imagen no puede pesar más de 2MB.',
        ]);

        $data = $request->except('portada');

        if ($request->hasFile('portada')) {
            // Eliminar portada anterior si existe
            if ($libro->portada && file_exists(public_path('uploads/portadas/' . $libro->portada))) {
                unlink(public_path('uploads/portadas/' . $libro->portada));
            }

            $file = $request->file('portada');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/portadas'), $filename);
            $data['portada'] = $filename;
        }

        $libro->update($data);

        return redirect()->route('admin.libros.index')->with('success', 'Libro actualizado correctamente.');
    }

    public function destroy(Libro $libro)
    {
        if ($libro->portada && file_exists(public_path('uploads/portadas/' . $libro->portada))) {
            unlink(public_path('uploads/portadas/' . $libro->portada));
        }

        $libro->delete();

        return redirect()->route('admin.libros.index')->with('success', 'Libro eliminado correctamente.');
    }
}