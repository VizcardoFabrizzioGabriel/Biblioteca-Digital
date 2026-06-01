<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function carrito()
    {
        return $this->hasMany(Carrito::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }

    public function esAdmin()
    {
        return $this->rol === 'administrador';
    }

    public function esUsuario()
    {
        return $this->rol === 'usuario';
    }
}