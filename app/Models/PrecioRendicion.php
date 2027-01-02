<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PrecioRendicion extends Model
{
    protected $table = 'precios_rendicion';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $fillable = [
        'producto_id',
        'precio',
        'desde',
        'hasta',
        'observacion',
        'activo',
        'usuario_id',
    ];

    protected $casts = [
        'desde' => 'date',
        'hasta' => 'date',
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    // Precio de rendición que rige en una fecha para un producto
    public static function vigente(int $productoId, $fecha): ?self
    {
        $fecha = Carbon::parse($fecha)->toDateString();

        return static::where('producto_id', $productoId)
            ->where('activo', 1)
            ->whereDate('desde', '<=', $fecha)
            ->where(function ($consulta) use ($fecha) {
                $consulta->whereNull('hasta')->orWhereDate('hasta', '>=', $fecha);
            })
            ->orderByDesc('desde')
            ->first();
    }

    public function estadoVigencia(): string
    {
        $hoy = Carbon::today();

        if (! $this->activo) {
            return 'Deshabilitado';
        }

        if ($this->desde->gt($hoy)) {
            return 'Programado';
        }

        if ($this->hasta && $this->hasta->lt($hoy)) {
            return 'Vencido';
        }

        return 'Vigente';
    }
}