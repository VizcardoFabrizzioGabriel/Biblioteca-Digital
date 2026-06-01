<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'autor',
        'anio',
        'precio',
        'portada',
        'genero_id',
    ];

    public function genero()
    {
        return $this->belongsTo(Genero::class);
    }

    public function carritos()
    {
        return $this->hasMany(Carrito::class);
    }

    public function getPortadaUrlAttribute()
    {
        if ($this->portada) {
            return asset('uploads/portadas/' . $this->portada);
        }
        return asset('images/placeholder-libro.png');
    }
}