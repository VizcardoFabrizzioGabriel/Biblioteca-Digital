@extends('layouts.app')

@section('title', 'Editar Genero')
@section('page-title', 'Editar Genero')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <div class="card-title">Editar Genero</div>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.generos.update', $genero) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-input" value="{{ old('nombre', $genero->nombre) }}" required>
                @error('nombre')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Descripcion</label>
                <textarea name="descripcion" class="form-textarea" rows="4">{{ old('descripcion', $genero->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
                <a href="{{ route('admin.generos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection