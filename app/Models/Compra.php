<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'compras';

    protected $fillable = [
        'user_id',
        'total',
        'estado',
        'fecha_compra',
    ];

    protected $casts = [
        'fecha_compra' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'compra_libro')
            ->withPivot('cantidad', 'precio_unitario')
            ->withTimestamps();
    }

    public function detalles()
    {
        return $this->hasMany(CompraLibro::class);
    }
}