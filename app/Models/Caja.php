<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Caja extends Model
{
    protected $table = 'cajas';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $fillable = [
        'codigo',
        'nombre',
        'chofer_id',
        'almacen_id',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function chofer(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'chofer_id');
    }

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class, 'almacen_id');
    }

    // Las cajas de camiones tercerizados rinden con el precio de rendición
    public function esTercerizada(): bool
    {
        return $this->almacen?->tipo === 'DISTRIBUCION_TERCERIZADO';
    }
}