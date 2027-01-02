<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    protected $table = 'almacenes';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    // Almacén común de la empresa (central, reserva, observados...). No lleva placa
    public const TIPOS_FIJOS = [
        'ALMACEN_EMPRESA' => 'Almacén de la empresa',
    ];

    // Camiones (la placa es obligatoria)
    public const TIPOS_CAMION = [
        'TRANSPORTE_CARGA' => 'Camión - Transporte de carga (camión grande)',
        'DISTRIBUCION_EMPRESA' => 'Camión - Distribución normal (empresa)',
        'DISTRIBUCION_TERCERIZADO' => 'Camión - Distribución tercerizado',
    ];

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'placa',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public static function todosLosTipos(): array
    {
        return self::TIPOS_FIJOS + self::TIPOS_CAMION;
    }

    public function nombreTipo(): string
    {
        return self::todosLosTipos()[$this->tipo] ?? $this->tipo;
    }

    public function esCamion(): bool
    {
        return array_key_exists($this->tipo, self::TIPOS_CAMION);
    }

    // Texto para mostrar el almacén en listas: código, nombre y, si es camión, la placa
    public function etiqueta(bool $conTipo = false): string
    {
        $texto = "{$this->codigo} - {$this->nombre}";

        if ($this->esCamion() && filled($this->placa)) {
            $texto .= " · Placa {$this->placa}";
        }

        if ($conTipo) {
            $texto .= ' · '.$this->nombreTipo();
        }

        return $texto;
    }
}