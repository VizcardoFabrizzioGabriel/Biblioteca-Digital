@extends('layouts.app')

@section('title', 'Carrito')
@section('page-title', 'Mi Carrito')

@section('content')
@if($items->count() > 0)
    @foreach($items as $item)
    <div class="cart-item">
        <div style="width: 80px; height: 120px; border-radius: 8px; overflow: hidden; flex-shrink: 0; background: var(--bg-tertiary);">
            @if($item->libro->portada)
                <img src="{{ $item->libro->portada_url }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-book" style="color: var(--text-muted);"></i>
                </div>
            @endif
        </div>
        <div class="cart-item-info">
            <div class="cart-item-title">{{ $item->libro->titulo }}</div>
            <div class="cart-item-author">{{ $item->libro->autor }}</div>
            <div class="cart-item-price">${{ number_format($item->libro->precio, 2) }} c/u</div>
            <div class="cart-item-actions">
                <form action="{{ route('carrito.actualizar', $item) }}" method="POST" class="quantity-control">
                    @csrf
                    @method('PUT')
                    <button type="submit" name="cantidad" value="{{ $item->cantidad - 1 }}" {{ $item->cantidad <= 1 ? 'disabled' : '' }}>-</button>
                    <span>{{ $item->cantidad }}</span>
                    <button type="submit" name="cantidad" value="{{ $item->cantidad + 1 }}">+</button>
                </form>
                <span style="color: var(--accent-cyan); font-weight: 700;">Subtotal: ${{ number_format($item->subtotal, 2) }}</span>
                <form action="{{ route('carrito.eliminar', $item) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <div class="card" style="margin-top: 24px;">
        <div class="card-body" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 14px; color: var(--text-muted);">Total a pagar</div>
                <div style="font-size: 28px; font-weight: 800; color: var(--accent-cyan);">${{ number_format($total, 2) }}</div>
            </div>
            <div style="display: flex; gap: 12px;">
                <form action="{{ route('carrito.vaciar') }}" method="POST" onsubmit="return confirm('Estas seguro de vaciar el carrito?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash-alt"></i> Vaciar</button>
                </form>
                <form action="{{ route('compras.confirmar') }}" method="POST" onsubmit="return confirm('Confirmar compra por ${{ number_format($total, 2) }}?');">
                    @csrf
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Confirmar Compra</button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="empty-state-title">Tu carrito esta vacio</div>
        <div class="empty-state-text">Explora el catalogo y agrega libros que te interesen.</div>
        <a href="{{ route('catalogo.index') }}" class="btn btn-primary" style="margin-top: 20px;">
            <i class="fas fa-compass"></i> Explorar Catalogo
        </a>
    </div>
@endif
@endsection