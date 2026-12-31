<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TurnoCaja extends Model
{
    protected $table = 'turnos_caja';

    public $timestamps = false;

    protected $fillable = [
        'caja_id',
        'cajero_id',
        'fecha_apertura',
        'fecha_cierre',
        'monto_apertura',
        'monto_cierre_declarado',
        'estado',
    ];

    protected $casts = [
        'fecha_apertura' => 'datetime',
        'fecha_cierre' => 'datetime',
        'monto_apertura' => 'decimal:2',
        'monto_cierre_declarado' => 'decimal:2',
    ];

    public function cajero(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cajero_id');
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'caja_id');
    }
}