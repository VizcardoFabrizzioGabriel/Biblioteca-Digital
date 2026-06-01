<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Catálogo público (accesible sin autenticación según requisitos)
Route::get('/catalogo', [\App\Http\Controllers\CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/{libro}', [\App\Http\Controllers\CatalogoController::class, 'show'])->name('catalogo.show');

/*
|--------------------------------------------------------------------------
| Rutas Autenticadas (cualquier usuario autenticado)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    
    // Dashboard / redirección
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Perfil
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil/nombre', [PerfilController::class, 'updateNombre'])->name('perfil.nombre');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');
});

/*
|--------------------------------------------------------------------------
| Rutas de Usuario Normal (Carrito y Compras)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'rol:usuario'])->group(function () {
    
    // Carrito
    Route::get('/carrito', [\App\Http\Controllers\CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{libro}', [\App\Http\Controllers\CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::put('/carrito/actualizar/{carrito}', [\App\Http\Controllers\CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/eliminar/{carrito}', [\App\Http\Controllers\CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::delete('/carrito/vaciar', [\App\Http\Controllers\CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    
    // Compras
    Route::post('/compras/confirmar', [\App\Http\Controllers\CompraController::class, 'confirmar'])->name('compras.confirmar');
    Route::get('/compras/historial', [\App\Http\Controllers\CompraController::class, 'historial'])->name('compras.historial');
    Route::get('/compras/{compra}', [\App\Http\Controllers\CompraController::class, 'detalle'])->name('compras.detalle');
});

/*
|--------------------------------------------------------------------------
| Rutas de Administrador
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'rol:administrador'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Géneros
    Route::resource('generos', \App\Http\Controllers\Admin\GeneroController::class);
    
    // Libros
    Route::resource('libros', \App\Http\Controllers\Admin\LibroController::class);
    
    // Usuarios
    Route::get('/usuarios', [\App\Http\Controllers\Admin\UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/{user}', [\App\Http\Controllers\Admin\UsuarioController::class, 'show'])->name('usuarios.show');
    Route::delete('/usuarios/{user}', [\App\Http\Controllers\Admin\UsuarioController::class, 'destroy'])->name('usuarios.destroy');
});