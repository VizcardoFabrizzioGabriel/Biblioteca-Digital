<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompraLibro extends Model
{
    use HasFactory;

    protected $table = 'compra_libro';

    protected $fillable = [
        'compra_id',
        'libro_id',
        'cantidad',
        'precio_unitario',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
}