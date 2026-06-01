<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Compra;
use App\Models\CompraLibro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function confirmar(Request $request)
    {
        $items = Carrito::with('libro')->where('user_id', Auth::id())->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Tu carrito esta vacio.');
        }

        $total = $items->sum(function ($item) {
            return $item->cantidad * $item->libro->precio;
        });

        DB::beginTransaction();

        try {
            $compra = Compra::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'estado' => 'completada',
            ]);

            foreach ($items as $item) {
                CompraLibro::create([
                    'compra_id' => $compra->id,
                    'libro_id' => $item->libro_id,
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $item->libro->precio,
                ]);
            }

            Carrito::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('compras.historial')->with('success', 'Compra realizada con exito.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar la compra. Intentalo de nuevo.');
        }
    }

    public function historial()
    {
        $compras = Compra::with('libros')
            ->where('user_id', Auth::id())
            ->orderBy('fecha_compra', 'desc')
            ->paginate(10);

        return view('compras.historial', compact('compras'));
    }

    public function detalle(Compra $compra)
    {
        if ($compra->user_id !== Auth::id()) {
            abort(403);
        }

        $compra->load('detalles.libro');

        return view('compras.detalle', compact('compra'));
    }
}