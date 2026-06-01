@extends('layouts.principal')

@section('titulo', 'Editar Libro')

@section('contenido')
<h1 class="page-title">Editar Libro</h1>

<div class="card">
    <form action="{{ route('libros.update', $libro) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Titulo</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $libro->titulo) }}" required>
            @error('titulo')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Autor</label>
            <input type="text" name="autor" class="form-control" value="{{ old('autor', $libro->autor) }}" required>
            @error('autor')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Anio</label>
            <input type="number" name="anio" class="form-control" value="{{ old('anio', $libro->anio) }}" required>
            @error('anio')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio', $libro->precio) }}" required>
            @error('precio')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Genero</label>
            <select name="genero_id" class="form-control" required>
                <option value="">Selecciona un genero</option>
                @foreach($generos as $genero)
                    <option value="{{ $genero->id }}" {{ old('genero_id', $libro->genero_id) == $genero->id ? 'selected' : '' }}>{{ $genero->nombre }}</option>
                @endforeach
            </select>
            @error('genero_id')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Portada Actual</label>
            <div class="mb-3">
                @if($libro->portada)
                    <img src="{{ asset('imagenes/portadas/' . $libro->portada) }}" alt="Portada actual" style="max-width: 150px; border-radius: 8px; border: 1px solid #2d2d3a;">
                @else
                    <div class="img-placeholder" style="width: 150px; height: 200px;">Sin Portada</div>
                @endif
            </div>
            <label class="form-label">Nueva Portada (dejar en blanco para mantener actual)</label>
            <input type="file" name="portada" class="form-control" accept="image/jpeg,image/png,image/gif">
            @error('portada')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="{{ route('libros.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection