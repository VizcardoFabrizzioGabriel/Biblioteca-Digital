<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PerfilController extends Controller
{
    public function edit()
    {
        return view('perfil.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function updateNombre(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nombre' => 'required|string|min:2|max:100',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',
        ]);

        $user->update([
            'nombre' => $request->nombre,
        ]);

        return back()->with('success', 'Nombre actualizado correctamente.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password_actual' => 'required',
            'password_nueva' => 'required|string|min:8',
            'password_nueva_confirmation' => 'required',
        ], [
            'password_actual.required' => 'Debes ingresar tu contraseña actual.',
            'password_nueva.required' => 'La nueva contraseña es obligatoria.',
            'password_nueva.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password_nueva_confirmation.required' => 'Debes confirmar la nueva contraseña.',
        ]);

        if (!Hash::check($request->password_actual, $user->password)) {
            throw ValidationException::withMessages([
                'password_actual' => 'La contraseña actual no es correcta.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password_nueva),
        ]);

        return back()->with('success', 'Contraseña cambiada correctamente.');
    }
}