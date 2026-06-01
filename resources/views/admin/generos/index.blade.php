@extends('layouts.app')

@section('title', 'Generos')
@section('page-title', 'Gestion de Generos')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div></div>
    <a href="{{ route('admin.generos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Genero
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Libros</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($generos as $genero)
                <tr>
                    <td>{{ $genero->id }}</td>
                    <td style="font-weight: 600; color: var(--text-primary);">{{ $genero->nombre }}</td>
                    <td>{{ Str::limit($genero->descripcion, 60) }}</td>
                    <td>{{ $genero->libros_count }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.generos.edit', $genero) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.generos.destroy', $genero) }}" method="POST" onsubmit="return confirm('Eliminar este genero?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        No hay generos registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination">
    {{ $generos->links() }}
</div>
@endsection