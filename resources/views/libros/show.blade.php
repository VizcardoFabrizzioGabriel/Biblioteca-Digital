@extends('layouts.principal')

@section('titulo', 'Detalle del Libro')

@section('contenido')
<h1 class="page-title">Detalle del Libro</h1>

<div class="card">
    <div class="d-flex gap-4" style="flex-wrap: wrap;">
        <div>
            @if($libro->portada)
                <img src="{{ asset('imagenes/portadas/' . $libro->portada) }}" alt="{{ $libro->titulo }}" class="img-detail">
            @else
                <div class="img-placeholder" style="width: 300px; height: 400px;">Sin Portada</div>
            @endif
        </div>
        
        <div style="flex: 1; min-width: 280px;">
            <div class="card-header" style="padding-left: 0; border-bottom: none; font-size: 24px;">{{ $libro->titulo }}</div>
            
            <div class="mb-3"><strong style="color: #b9bbbe;">Autor:</strong> <span style="color: #ffffff;">{{ $libro->autor }}</span></div>
            <div class="mb-3"><strong style="color: #b9bbbe;">Anio:</strong> <span style="color: #ffffff;">{{ $libro->anio }}</span></div>
            <div class="mb-3"><strong style="color: #b9bbbe;">Genero:</strong> <span style="color: #ffffff;">{{ $libro->genero->nombre }}</span></div>
            <div class="mb-4"><strong style="color: #b9bbbe;">Precio:</strong> <span style="color: #5865F2; font-size: 24px; font-weight: 700;">${{ number_format($libro->precio, 2) }}</span></div>

            <div class="d-flex gap-3">
                <a href="{{ route('libros.index') }}" class="btn btn-secondary">Volver</a>
                
                @if(Auth::user()->esAdmin())
                    <a href="{{ route('libros.edit', $libro) }}" class="btn btn-warning">Editar</a>
                @else
                    <form action="{{ route('carrito.agregar', $libro) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">Agregar al Carrito</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection