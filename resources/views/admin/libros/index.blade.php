@extends('layouts.app')

@section('title', 'Libros')
@section('page-title', 'Gestion de Libros')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div></div>
    <a href="{{ route('admin.libros.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Libro
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Portada</th>
                    <th>Titulo</th>
                    <th>Autor</th>
                    <th>Ano</th>
                    <th>Precio</th>
                    <th>Genero</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($libros as $libro)
                <tr>
                    <td>
                        <div style="width: 50px; height: 75px; border-radius: 6px; overflow: hidden; background: var(--bg-tertiary);">
                            @if($libro->portada)
                                <img src="{{ $libro->portada_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-book" style="color: var(--text-muted); font-size: 16px;"></i>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td style="font-weight: 600; color: var(--text-primary);">{{ $libro->titulo }}</td>
                    <td>{{ $libro->autor }}</td>
                    <td>{{ $libro->anio }}</td>
                    <td style="color: var(--accent-cyan); font-weight: 700;">${{ number_format($libro->precio, 2) }}</td>
                    <td><span class="book-genre">{{ $libro->genero->nombre }}</span></td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.libros.edit', $libro) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.libros.destroy', $libro) }}" method="POST" onsubmit="return confirm('Eliminar este libro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        No hay libros registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination">
    {{ $libros->links() }}
</div>
@endsection