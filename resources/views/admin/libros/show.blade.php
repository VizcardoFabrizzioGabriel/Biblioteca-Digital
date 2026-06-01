@extends('layouts.app')

@section('title', $libro->titulo)
@section('page-title', 'Detalle del Libro')

@section('content')
<div class="card">
    <div class="card-body" style="display: grid; grid-template-columns: 200px 1fr; gap: 32px; align-items: start;">
        <div>
            @if($libro->portada)
                <img src="{{ $libro->portada_url }}" style="width: 100%; border-radius: 12px; border: 1px solid var(--border-subtle);">
            @else
                <div style="aspect-ratio: 2/3; border-radius: 12px; background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-book" style="font-size: 48px; color: var(--text-muted);"></i>
                </div>
            @endif
        </div>
        <div>
            <div class="book-genre" style="display: inline-block; margin-bottom: 12px;">{{ $libro->genero->nombre }}</div>
            <h1 style="font-size: 24px; font-weight: 700; margin-bottom: 8px;">{{ $libro->titulo }}</h1>
            <p style="color: var(--text-secondary); margin-bottom: 16px;">por {{ $libro->autor }}</p>
            
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
                <div style="padding: 12px 16px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">Ano</div>
                    <div style="font-weight: 700; font-size: 18px;">{{ $libro->anio }}</div>
                </div>
                <div style="padding: 12px 16px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">Precio</div>
                    <div style="font-weight: 700; font-size: 18px; color: var(--accent-cyan);">${{ number_format($libro->precio, 2) }}</div>
                </div>
                <div style="padding: 12px 16px; background: var(--bg-tertiary); border-radius: 10px;">
                    <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">Genero</div>
                    <div style="font-weight: 700; font-size: 18px;">{{ $libro->genero->nombre }}</div>
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <a href="{{ route('admin.libros.edit', $libro) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="{{ route('admin.libros.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>
@endsection