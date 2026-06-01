<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function index()
    {
        $items = Carrito::with('libro')->where('user_id', Auth::id())->get();
        $total = $items->sum(function ($item) {
            return $item->cantidad * $item->libro->precio;
        });
        return view('carrito.index', compact('items', 'total'));
    }

    public function agregar(Libro $libro)
    {
        $item = Carrito::where('user_id', Auth::id())
            ->where('libro_id', $libro->id)
            ->first();

        if ($item) {
            $item->increment('cantidad');
        } else {
            Carrito::create([
                'user_id' => Auth::id(),
                'libro_id' => $libro->id,
                'cantidad' => 1,
            ]);
        }

        return back()->with('success', 'Libro agregado al carrito.');
    }

    public function actualizar(Request $request, Carrito $carrito)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1|max:99',
        ]);

        $carrito->update([
            'cantidad' => $request->cantidad,
        ]);

        return back()->with('success', 'Cantidad actualizada.');
    }

    public function eliminar(Carrito $carrito)
    {
        $carrito->delete();
        return back()->with('success', 'Item eliminado del carrito.');
    }

    public function vaciar()
    {
        Carrito::where('user_id', Auth::id())->delete();
        return back()->with('success', 'Carrito vaciado correctamente.');
    }
}