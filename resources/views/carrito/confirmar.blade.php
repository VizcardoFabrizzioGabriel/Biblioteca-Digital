@extends('layouts.principal')

@section('titulo', 'Confirmar Compra')

@section('contenido')
<h1 class="page-title">Confirmar Compra</h1>

<div class="card mb-4">
    <div class="card-header">Resumen de tu pedido</div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Libro</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carritos as $item)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $item->libro->titulo }}</div>
                        <div style="font-size: 13px; color: #b9bbbe;">{{ $item->libro->autor }}</div>
                    </td>
                    <td>{{ $item->cantidad }}</td>
                    <td>${{ number_format($item->libro->precio, 2) }}</td>
                    <td style="font-weight: 600; color: #5865F2;">${{ number_format($item->libro->precio * $item->cantidad, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 24px; padding: 20px; background-color: #16161f; border-radius: 8px; text-align: right;">
        <div style="font-size: 14px; color: #b9bbbe; margin-bottom: 4px;">Total a pagar</div>
        <div style="font-size: 32px; font-weight: 700; color: #5865F2;">${{ number_format($total, 2) }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">Metodo de pago (Simulado)</div>
    <p style="color: #b9bbbe; margin-bottom: 16px;">Esta es una simulacion. No se procesara ningun pago real.</p>
    
    <form action="{{ route('carrito.comprar') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Nombre en la tarjeta</label>
            <input type="text" class="form-control" placeholder="Fabrizzio" required>
        </div>

        <div class="form-group">
            <label class="form-label">Numero de tarjeta (simulado)</label>
            <input type="text" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label">Fecha de expiracion</label>
                <input type="text" class="form-control" placeholder="MM/AA" maxlength="5" required>
            </div>
            <div class="form-group">
                <label class="form-label">CVV</label>
                <input type="text" class="form-control" placeholder="123" maxlength="3" required>
            </div>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="btn btn-success" style="font-size: 16px; padding: 12px 32px;">Confirmar Compra</button>
            <a href="{{ route('carrito.index') }}" class="btn btn-secondary">Volver al Carrito</a>
        </div>
    </form>
</div>
@endsection