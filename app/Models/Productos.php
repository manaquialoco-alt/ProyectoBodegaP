<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['codigo', 'nombre', 'categoria', 'unidad_medida', 'stock', 'stock_minimo'];

    protected $casts = [
        'stock' => 'decimal:2',
        'stock_minimo' => 'decimal:2',
    ];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }


    public function getStockBajoAttribute(): bool
    {
        return (float) $this->stock <= (float) $this->stock_minimo;
    }
}