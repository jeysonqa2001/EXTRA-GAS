<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Almacen;

class PanelInventarioController extends Controller
{
    public function inicio()
    {
        $totalAlmacenes = Almacen::where('activo', 1)->count();

        $totalCamiones = Almacen::where('activo', 1)
            ->whereIn('tipo', array_keys(Almacen::TIPOS_CAMION))
            ->count();

        $totalAlmacenesEmpresa = $totalAlmacenes - $totalCamiones;

        return view('inventario.panel', compact('totalAlmacenes', 'totalCamiones', 'totalAlmacenesEmpresa'));
    }
}