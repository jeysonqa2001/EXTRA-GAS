<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Almacen;
use App\Servicios\InventarioServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KardexController extends Controller
{
    public function ver(Request $solicitud)
    {
        $almacenes = Almacen::orderBy('codigo')->get();
        $productos = DB::table('productos_glp')->orderBy('descripcion')->get();

        // Con un solo producto, se elige solo
        if (! $solicitud->filled('producto_id') && $productos->count() === 1) {
            $solicitud->merge(['producto_id' => $productos->first()->id]);
        }

        $resultado = null;

        if ($solicitud->filled('almacen_id')) {
            $datos = $solicitud->validate([
                'almacen_id' => ['required', 'integer', 'exists:almacenes,id'],
                'producto_id' => ['required', 'integer', 'exists:productos_glp,id'],
                'estado_garrafa' => ['required', Rule::in(array_keys(InventarioServicio::ESTADOS))],
                'desde' => ['nullable', 'date'],
                'hasta' => ['nullable', 'date', Rule::when($solicitud->filled('desde'), ['after_or_equal:desde'])],
            ], [
                'almacen_id.exists' => 'El almacén no existe.',
                'producto_id.required' => 'Selecciona el producto.',
                'estado_garrafa.required' => 'Selecciona el estado de las garrafas.',
                'desde.date' => 'La fecha de inicio no es válida.',
                'hasta.date' => 'La fecha final no es válida.',
                'hasta.after_or_equal' => 'La fecha final no puede ser anterior a la de inicio.',
            ]);

            $resultado = $this->calcularKardex($datos);
            $resultado['almacen'] = $almacenes->firstWhere('id', (int) $datos['almacen_id']);
            $resultado['producto'] = $productos->firstWhere('id', (int) $datos['producto_id']);
            $resultado['estado'] = InventarioServicio::ESTADOS[$datos['estado_garrafa']];
        }

        return view('inventario.kardex', compact('almacenes', 'productos', 'resultado'));
    }

    private function calcularKardex(array $datos): array
    {
        $base = DB::table('movimientos_inventario as m')
            ->join('tipos_movimiento_inventario as t', 't.id', '=', 'm.tipo_movimiento_id')
            ->where('m.almacen_id', $datos['almacen_id'])
            ->where('m.producto_id', $datos['producto_id'])
            ->where('m.estado_garrafa', $datos['estado_garrafa'])
            ->whereNotNull('t.signo');

        $desde = $datos['desde'] ?? null;
        $hasta = $datos['hasta'] ?? null;

        // Saldo con el que arranca el período (todo lo anterior a la fecha de inicio)
        $saldoInicial = 0;

        if ($desde) {
            $saldoInicial = (int) (clone $base)
                ->where('m.fecha_hora', '<', $desde.' 00:00:00')
                ->sum(DB::raw('m.cantidad * t.signo'));
        }

        $consulta = (clone $base)
            ->leftJoin('usuarios as u', 'u.id', '=', 'm.usuario_id')
            ->select(
                'm.id',
                'm.fecha_hora',
                'm.cantidad',
                'm.nro_documento_referencia',
                'm.motivo_descripcion',
                't.descripcion as tipo',
                't.signo',
                'u.nombre as usuario'
            )
            ->orderBy('m.fecha_hora')
            ->orderBy('m.id');

        if ($desde) {
            $consulta->where('m.fecha_hora', '>=', $desde.' 00:00:00');
        }

        if ($hasta) {
            $consulta->where('m.fecha_hora', '<=', $hasta.' 23:59:59');
        }

        $movimientos = $consulta->get();

        $saldo = $saldoInicial;
        $totalEntradas = 0;
        $totalSalidas = 0;

        foreach ($movimientos as $movimiento) {
            $movimiento->entrada = $movimiento->signo > 0 ? $movimiento->cantidad : 0;
            $movimiento->salida = $movimiento->signo < 0 ? $movimiento->cantidad : 0;

            $saldo += $movimiento->signo * $movimiento->cantidad;
            $movimiento->saldo = $saldo;

            $totalEntradas += $movimiento->entrada;
            $totalSalidas += $movimiento->salida;
        }

        return [
            'movimientos' => $movimientos,
            'saldoInicial' => $saldoInicial,
            'saldoFinal' => $saldo,
            'totalEntradas' => $totalEntradas,
            'totalSalidas' => $totalSalidas,
            'desde' => $desde,
            'hasta' => $hasta,
        ];
    }
}