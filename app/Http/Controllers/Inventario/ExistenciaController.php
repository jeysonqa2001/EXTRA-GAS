<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Almacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExistenciaController extends Controller
{
    public function listar(Request $solicitud)
    {
        $consulta = DB::table('movimientos_inventario as m')
            ->join('tipos_movimiento_inventario as t', 't.id', '=', 'm.tipo_movimiento_id')
            ->join('almacenes as a', 'a.id', '=', 'm.almacen_id')
            ->join('productos_glp as p', 'p.id', '=', 'm.producto_id')
            ->whereNotNull('t.signo')
            ->selectRaw("
                a.id as almacen_id,
                a.codigo as almacen_codigo,
                a.nombre as almacen_nombre,
                p.id as producto_id,
                p.descripcion as producto,
                p.capacidad_kg,
                SUM(CASE WHEN m.estado_garrafa = 'LLENA' THEN m.cantidad * t.signo ELSE 0 END) as llenas,
                SUM(CASE WHEN m.estado_garrafa = 'VACIA' THEN m.cantidad * t.signo ELSE 0 END) as vacias,
                SUM(CASE WHEN m.estado_garrafa = 'DEFECTUOSA' THEN m.cantidad * t.signo ELSE 0 END) as defectuosas
            ")
            ->groupBy('a.id', 'a.codigo', 'a.nombre', 'p.id', 'p.descripcion', 'p.capacidad_kg')
            ->orderBy('a.codigo')
            ->orderBy('p.descripcion');

        if ($solicitud->filled('almacen_id')) {
            $consulta->where('m.almacen_id', $solicitud->input('almacen_id'));
        }

        $existencias = $consulta->get();
        $almacenes = Almacen::orderBy('codigo')->get();

        return view('inventario.existencias', compact('existencias', 'almacenes'));
    }
}