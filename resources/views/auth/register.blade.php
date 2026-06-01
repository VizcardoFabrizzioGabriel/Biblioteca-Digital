@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="auth-title">Crear cuenta</h1>
            <p class="auth-subtitle">Unete a la Biblioteca Digital</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="nombre" class="form-input" placeholder="Tu nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Correo electronico</label>
                <input type="email" name="email" class="form-input" placeholder="tu@email.com" value="{{ old('email') }}" required>
                @error('email')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Contrasena</label>
                <input type="password" name="password" class="form-input" placeholder="Minimo 8 caracteres" required>
                @error('password')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Confirmar contrasena</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Repite tu contrasena" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-user-check"></i>
                Crear Cuenta
            </button>
        </form>

        <div class="auth-footer">
            Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesion</a>
        </div>
    </div>
</div>
@endsection