<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::where('rol', 'usuario')->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function show(User $user)
    {
        if ($user->rol === 'administrador') {
            abort(403, 'No puedes ver detalles de otros administradores.');
        }
        return view('admin.usuarios.show', compact('user'));
    }

    public function destroy(User $user)
    {
        if ($user->rol === 'administrador') {
            abort(403, 'No puedes eliminar administradores.');
        }

        $user->delete();
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}