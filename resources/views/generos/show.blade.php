@extends('layouts.principal')

@section('titulo', 'Detalle de Genero')

@section('contenido')
<h1 class="page-title">Detalle del Genero</h1>

<div class="card">
    <div class="card-header">{{ $genero->nombre }}</div>
    <p style="color: #b9bbbe; margin-bottom: 16px;">{{ $genero->descripcion ?? 'Sin descripcion' }}</p>
    
    <div class="d-flex gap-3">
        <a href="{{ route('generos.index') }}" class="btn btn-secondary">Volver</a>
        @if(Auth::user()->esAdmin())
            <a href="{{ route('generos.edit', $genero) }}" class="btn btn-warning">Editar</a>
        @endif
    </div>
</div>

<h2 class="page-title" style="font-size: 22px; margin-top: 32px;">Libros de este Genero</h2>

<div class="grid">
    @forelse($genero->libros as $libro)
    <div class="grid-item">
        @if($libro->portada)
            <img src="{{ asset('imagenes/portadas/' . $libro->portada) }}" alt="{{ $libro->titulo }}">
        @else
            <div style="height: 200px; background: #2d2d3a; display: flex; align-items: center; justify-content: center; color: #5d5d6b;">Sin Portada</div>
        @endif
        <div class="grid-body">
            <div class="grid-title">{{ $libro->titulo }}</div>
            <div class="grid-text">{{ $libro->autor }}</div>
            <div class="grid-price">${{ number_format($libro->precio, 2) }}</div>
            <a href="{{ route('libros.show', $libro) }}" class="btn btn-primary btn-sm mt-3">Ver Detalle</a>
        </div>
    </div>
    @empty
    <p style="color: #b9bbbe;">No hay libros en este genero.</p>
    @endforelse
</div>
@endsection