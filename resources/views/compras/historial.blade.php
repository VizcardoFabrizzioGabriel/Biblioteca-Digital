@extends('layouts.app')

@section('title', 'Mis Compras')
@section('page-title', 'Historial de Compras')

@section('content')
@if($compras->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($compras as $compra)
                <tr>
                    <td>#{{ $compra->id }}</td>
                    <td>{{ $compra->fecha_compra->format('d/m/Y H:i') }}</td>
                    <td style="color: var(--accent-cyan); font-weight: 700;">${{ number_format($compra->total, 2) }}</td>
                    <td>
                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; 
                            background: {{ $compra->estado === 'completada' ? 'rgba(16, 185, 129, 0.15)' : 'rgba(245, 158, 11, 0.15)' }};
                            color: {{ $compra->estado === 'completada' ? 'var(--accent-success)' : 'var(--accent-warning)' }};">
                            {{ ucfirst($compra->estado) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('compras.detalle', $compra) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">
        {{ $compras->links() }}
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fas fa-receipt"></i></div>
        <div class="empty-state-title">No has realizado compras</div>
        <div class="empty-state-text">Tu historial de compras aparecera aqui.</div>
        <a href="{{ route('catalogo.index') }}" class="btn btn-primary" style="margin-top: 20px;">
            <i class="fas fa-compass"></i> Ir al Catalogo
        </a>
    </div>
@endif
@endsection