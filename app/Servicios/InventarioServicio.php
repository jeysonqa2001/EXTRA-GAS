<?php

namespace App\Servicios;

use DomainException;
use Illuminate\Support\Facades\DB;

class InventarioServicio
{
    public const ESTADOS = [
        'LLENA' => 'Llena',
        'VACIA' => 'Vacía',
        'DEFECTUOSA' => 'Defectuosa',
    ];

    public const TIPOS_AJUSTE = [
        'AJUSTE_POSITIVO' => 'Ajuste (aumentar stock)',
        'AJUSTE_NEGATIVO' => 'Ajuste (disminuir stock)',
        'MERMA' => 'Merma',
    ];

    // Stock actual = suma de los movimientos (cantidad x signo del tipo)
    public function existencia(int $almacenId, int $productoId, string $estado, bool $bloquear = false): int
    {
        $consulta = DB::table('movimientos_inventario as m')
            ->join('tipos_movimiento_inventario as t', 't.id', '=', 'm.tipo_movimiento_id')
            ->where('m.almacen_id', $almacenId)
            ->where('m.producto_id', $productoId)
            ->where('m.estado_garrafa', $estado)
            ->whereNotNull('t.signo');

        if ($bloquear) {
            $consulta->lockForUpdate();
        }

        return (int) $consulta->sum(DB::raw('m.cantidad * t.signo'));
    }

    // Registra un movimiento. Llamarlo dentro de DB::transaction().
    // Si el tipo resta, valida que haya stock suficiente.
    public function registrar(
        string $codigoTipo,
        int $almacenId,
        int $productoId,
        string $estado,
        int $cantidad,
        int $usuarioId,
        ?string $referencia = null,
        ?string $motivo = null
    ): int {
        $tipo = DB::table('tipos_movimiento_inventario')
            ->where('codigo', $codigoTipo)
            ->whereNotNull('signo')
            ->first();

        if (! $tipo) {
            throw new DomainException(
                "No existe el tipo de movimiento {$codigoTipo}. Revisa que hayas ejecutado el SQL del inventario."
            );
        }

        if ((int) $tipo->signo < 0) {
            $disponible = $this->existencia($almacenId, $productoId, $estado, true);

            if ($cantidad > $disponible) {
                $nombreEstado = strtolower(self::ESTADOS[$estado] ?? $estado);

                throw new DomainException(
                    "Stock insuficiente: el almacén solo tiene {$disponible} garrafas {$nombreEstado}s de ese producto."
                );
            }
        }

        return DB::table('movimientos_inventario')->insertGetId([
            'almacen_id' => $almacenId,
            'producto_id' => $productoId,
            'usuario_id' => $usuarioId,
            'tipo_movimiento_id' => $tipo->id,
            'cantidad' => $cantidad,
            'estado_garrafa' => $estado,
            'nro_documento_referencia' => $referencia,
            'fecha_hora' => now(),
            'motivo_descripcion' => $motivo,
        ]);
    }
}