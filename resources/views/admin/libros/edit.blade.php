@extends('layouts.app')

@section('title', 'Editar Libro')
@section('page-title', 'Editar Libro')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <div class="card-title">Editar Libro</div>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.libros.update', $libro) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Titulo *</label>
                <input type="text" name="titulo" class="form-input" value="{{ old('titulo', $libro->titulo) }}" required>
                @error('titulo')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Autor *</label>
                <input type="text" name="autor" class="form-input" value="{{ old('autor', $libro->autor) }}" required>
                @error('autor')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Ano *</label>
                    <input type="number" name="anio" class="form-input" value="{{ old('anio', $libro->anio) }}" required>
                    @error('anio')
                        <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Precio *</label>
                    <input type="number" step="0.01" name="precio" class="form-input" value="{{ old('precio', $libro->precio) }}" required>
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
                        <option value="{{ $genero->id }}" {{ old('genero_id', $libro->genero_id) == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('genero_id')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Portada Actual</label>
                @if($libro->portada)
                    <img src="{{ $libro->portada_url }}" class="image-preview" style="margin-bottom: 12px;">
                @else
                    <div style="padding: 20px; background: var(--bg-tertiary); border-radius: 12px; text-align: center; color: var(--text-muted); margin-bottom: 12px;">
                        <i class="fas fa-image" style="font-size: 32px;"></i>
                        <div style="margin-top: 8px;">Sin portada</div>
                    </div>
                @endif
                <input type="file" name="portada" class="form-input" accept="image/*">
                <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">Deja en blanco para mantener la actual. JPG, PNG, GIF - max 2MB</div>
                @error('portada')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
                <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection