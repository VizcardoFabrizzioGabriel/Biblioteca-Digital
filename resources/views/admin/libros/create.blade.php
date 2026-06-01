@extends('layouts.app')

@section('title', 'Nuevo Libro')
@section('page-title', 'Crear Libro')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <div class="card-title">Informacion del Libro</div>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.libros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Titulo *</label>
                <input type="text" name="titulo" class="form-input" value="{{ old('titulo') }}" required>
                @error('titulo')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Autor *</label>
                <input type="text" name="autor" class="form-input" value="{{ old('autor') }}" required>
                @error('autor')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Ano *</label>
                    <input type="number" name="anio" class="form-input" value="{{ old('anio') }}" required>
                    @error('anio')
                        <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Precio *</label>
                    <input type="number" step="0.01" name="precio" class="form-input" value="{{ old('precio') }}" required>
                    @error('precio')
                        <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Genero *</label>
                <select name="genero_id" class="form-select" required>
                    <option value="">Selecciona un genero</option>
                    @foreach($generos as $genero)
                        <option value="{{ $genero->id }}" {{ old('genero_id') == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('genero_id')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Portada (JPG, PNG, GIF - max 2MB)</label>
                <input type="file" name="portada" class="form-input" accept="image/*">
                @error('portada')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar
                </button>
                <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection