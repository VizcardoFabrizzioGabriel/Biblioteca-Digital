@extends('layouts.app')

@section('title', $libro->titulo)
@section('page-title', 'Detalle del Libro')

@section('content')
<div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start;">
    <div>
        @if($libro->portada)
            <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}" class="detail-cover">
        @else
            <div class="detail-cover" style="display: flex; align-items: center; justify-content: center; background: var(--bg-tertiary);">
                <i class="fas fa-book" style="font-size: 64px; color: var(--text-muted);"></i>
            </div>
        @endif
    </div>

    <div class="detail-info">
        <div class="book-genre" style="display: inline-block; margin-bottom: 12px;">{{ $libro->genero->nombre }}</div>
        <h1>{{ $libro->titulo }}</h1>
        <div class="author">por {{ $libro->autor }}</div>
        <div class="price">${{ number_format($libro->precio, 2) }}</div>

        <div class="detail-meta">
            <div class="detail-meta-item"><strong>Ano:</strong> {{ $libro->anio }}</div>
            <div class="detail-meta-item"><strong>Genero:</strong> {{ $libro->genero->nombre }}</div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 24px;">
            @if(auth()->user()->esUsuario())
                <form action="{{ route('carrito.agregar', $libro) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-cart-plus"></i>
                        Agregar al Carrito
                    </button>
                </form>
            @endif
            <a href="{{ route('catalogo.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Volver
            </a>
        </div>
    </div>
</div>
@endsection