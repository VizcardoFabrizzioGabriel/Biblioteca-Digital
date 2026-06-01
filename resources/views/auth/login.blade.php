@extends('layouts.app')

@section('title', 'Iniciar Sesion')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-book-open"></i>
            </div>
            <h1 class="auth-title">Bienvenido de vuelta</h1>
            <p class="auth-subtitle">Ingresa tus credenciales para continuar</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Correo electronico</label>
                <input type="email" name="email" class="form-input" placeholder="tu@email.com" value="{{ old('email') }}" required>
                @error('email')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Contrasena</label>
                <input type="password" name="password" class="form-input" placeholder="********" required>
                @error('password')
                    <div class="form-error"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px; accent-color: var(--accent-primary);">
                <label for="remember" style="font-size: 13px; color: var(--text-secondary); cursor: pointer;">Recordarme</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-sign-in-alt"></i>
                Iniciar Sesion
            </button>
        </form>

        <div class="auth-footer">
            No tienes cuenta? <a href="{{ route('register') }}">Registrate aqui</a>
        </div>
    </div>
</div>
@endsection