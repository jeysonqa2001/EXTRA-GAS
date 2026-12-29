<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\Usuario;

class PanelAdministradorController extends Controller
{
    public function inicio()
    {
        $totalUsuarios = Usuario::count();
        $usuariosActivos = Usuario::where('activo', 1)->count();
        $totalRoles = Rol::count();

        return view('administrador.panel', compact('totalUsuarios', 'usuariosActivos', 'totalRoles'));
    }
}