@extends('layouts.app')

@section('title', 'Mi Perfil')
@section('page-title', 'Mi Perfil')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    <!-- Editar Nombre -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-user"></i> Informacion Personal</div>
        </div>
        <div class="card-body">
            <form action="{{ route('perfil.nombre') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="{{ old('nombre', $user->nombre) }}" required>
                    @error('nombre')
                        <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Correo Electronico</label>
                    <input type="email" class="form-input" value="{{ $user->email }}" disabled style="opacity: 0.6;">
                </div>

                <div class="form-group">
                    <label class="form-label">Rol</label>
                    <input type="text" class="form-input" value="{{ ucfirst($user->rol) }}" disabled style="opacity: 0.6;">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar Nombre
                </button>
            </form>
        </div>
    </div>

    <!-- Cambiar Contrasena -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-lock"></i> Cambiar Contrasena</div>
        </div>
        <div class="card-body">
            <form action="{{ route('perfil.password') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Contrasena Actual</label>
                    <input type="password" name="password_actual" class="form-input" required>
                    @error('password_actual')
                        <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nueva Contrasena</label>
                    <input type="password" name="password_nueva" class="form-input" required>
                    @error('password_nueva')
                        <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Confirmar Nueva Contrasena</label>
                    <input type="password" name="password_nueva_confirmation" class="form-input" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key"></i> Cambiar Contrasena
                </button>
            </form>
        </div>
    </div>
</div>
@endsection