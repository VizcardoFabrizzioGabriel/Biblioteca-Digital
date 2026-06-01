@extends('layouts.app')

@section('title', 'Catalogo')
@section('page-title', 'Explorar Catalogo')

@section('content')
<div class="books-grid">
    @forelse($libros as $libro)
        <a href="{{ route('catalogo.show', $libro) }}" class="book-card">
            <div class="book-cover">
                @if($libro->portada)
                    <img src="{{ $libro->portada_url }}" alt="{{ $libro->titulo }}">
                @else
                    <div class="book-cover-placeholder">
                        <i class="fas fa-book"></i>
                    </div>
                @endif
            </div>
            <div class="book-info">
                <div class="book-title">{{ $libro->titulo }}</div>
                <div class="book-author">{{ $libro->autor }}</div>
                <div class="book-meta">
                    <span class="book-price">${{ number_format($libro->precio, 2) }}</span>
                    <span class="book-genre">{{ $libro->genero->nombre }}</span>
                </div>
            </div>
        </a>
    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <div class="empty-state-icon"><i class="fas fa-books"></i></div>
            <div class="empty-state-title">No hay libros disponibles</div>
            <div class="empty-state-text">Vuelve mas tarde para descubrir nuevas lecturas.</div>
        </div>
    @endforelse
</div>

<div class="pagination">
    {{ $libros->links() }}
</div>
@endsection