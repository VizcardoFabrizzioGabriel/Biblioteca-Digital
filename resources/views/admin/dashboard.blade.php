@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-book"></i></div>
        <div class="stat-value">{{ \App\Models\Libro::count() }}</div>
        <div class="stat-label">Libros registrados</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="fas fa-tags"></i></div>
        <div class="stat-value">{{ \App\Models\Genero::count() }}</div>
        <div class="stat-label">Géneros disponibles</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ \App\Models\User::where('rol', 'usuario')->count() }}</div>
        <div class="stat-label">Usuarios registrados</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-shopping-bag"></i></div>
        <div class="stat-value">{{ \App\Models\Compra::count() }}</div>
        <div class="stat-label">Compras realizadas</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Bienvenido al Panel de Administración</div>
    </div>
    <div class="card-body">
        <p style="color: var(--text-secondary); line-height: 1.8;">
            Desde aquí puedes gestionar todos los aspectos de la Biblioteca Digital. 
            Usa el menú lateral para navegar entre las diferentes secciones.
        </p>
        <div style="margin-top: 24px; display: flex; gap: 12px;">
            <a href="{{ route('admin.generos.index') }}" class="btn btn-primary">
                <i class="fas fa-tags"></i> Gestionar Géneros
            </a>
            <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">
                <i class="fas fa-book"></i> Gestionar Libros
            </a>
        </div>
    </div>
</div>
@endsection