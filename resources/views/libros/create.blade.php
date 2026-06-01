@extends('layouts.principal')

@section('titulo', 'Nuevo Libro')

@section('contenido')
<h1 class="page-title">Crear Libro</h1>

<div class="card">
    <form action="{{ route('libros.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Titulo</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo') }}" required>
            @error('titulo')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Autor</label>
            <input type="text" name="autor" class="form-control" value="{{ old('autor') }}" required>
            @error('autor')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Anio</label>
            <input type="number" name="anio" class="form-control" value="{{ old('anio') }}" required>
            @error('anio')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio') }}" required>
            @error('precio')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Genero</label>
            <select name="genero_id" class="form-control" required>
                <option value="">Selecciona un genero</option>
                @foreach($generos as $genero)
                    <option value="{{ $genero->id }}" {{ old('genero_id') == $genero->id ? 'selected' : '' }}>{{ $genero->nombre }}</option>
                @endforeach
            </select>
            @error('genero_id')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Portada (opcional)</label>
            <input type="file" name="portada" class="form-control" accept="image/jpeg,image/png,image/gif">
            @error('portada')<<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('libros.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection