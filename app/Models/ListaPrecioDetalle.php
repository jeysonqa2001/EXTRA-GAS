<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListaPrecioDetalle extends Model
{
    protected $table = 'listas_precios_detalle';

    public $timestamps = false;

    protected $fillable = [
        'lista_precio_id',
        'producto_id',
        'precio_contado',
        'precio_credito',
    ];
}