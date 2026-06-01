@extends('layouts.app')

@section('title', 'Detalle de Compra')
@section('page-title', 'Compra #' . $compra->id)

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Informacion de la Compra</div>
        <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; 
            background: {{ $compra->estado === 'completada' ? 'rgba(16, 185, 129, 0.15)' : 'rgba(245, 158, 11, 0.15)' }};
            color: {{ $compra->estado === 'completada' ? 'var(--accent-success)' : 'var(--accent-warning)' }};">
            {{ ucfirst($compra->estado) }}
        </span>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px;">
            <div>
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Fecha</div>
                <div style="font-weight: 600; margin-top: 4px;">{{ $compra->fecha_compra->format('d/m/Y H:i') }}</div>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Total</div>
                <div style="font-weight: 800; font-size: 20px; color: var(--accent-cyan); margin-top: 4px;">${{ number_format($compra->total, 2) }}</div>
            </div>
            <div>
                <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Items</div>
                <div style="font-weight: 600; margin-top: 4px;">{{ $compra->detalles->sum('cantidad') }} libros</div>
            </div>
        </div>

        <div style="border-top: 1px solid var(--border-subtle); padding-top: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px;">Libros Comprados</h3>
            @foreach($compra->detalles as $detalle)
            <div class="cart-item">
                <div style="width: 60px; height: 90px; border-radius: 8px; overflow: hidden; flex-shrink: 0; background: var(--bg-tertiary);">
                    @if($detalle->libro->portada)
                        <img src="{{ $detalle->libro->portada_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-book" style="color: var(--text-muted); font-size: 20px;"></i>
                        </div>
                    @endif
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-title">{{ $detalle->libro->titulo }}</div>
                    <div class="cart-item-author">{{ $detalle->libro->autor }}</div>
                    <div style="display: flex; gap: 16px; font-size: 13px; color: var(--text-secondary);">
                        <span>Cantidad: {{ $detalle->cantidad }}</span>
                        <span>Precio: ${{ number_format($detalle->precio_unitario, 2) }}</span>
                        <span style="color: var(--accent-cyan); font-weight: 600;">Subtotal: ${{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('compras.historial') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver al Historial
    </a>
</div>
@endsection