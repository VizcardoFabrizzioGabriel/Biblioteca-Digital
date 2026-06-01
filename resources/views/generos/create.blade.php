@extends('layouts.app')

@section('title', 'Nuevo Genero')
@section('page-title', 'Crear Genero')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <div class="card-title">Informacion del Genero</div>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.generos.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-input" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Descripcion</label>
                <textarea name="descripcion" class="form-textarea" rows="4">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar
                </button>
                <a href="{{ route('admin.generos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection