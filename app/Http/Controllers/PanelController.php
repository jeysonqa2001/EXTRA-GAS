<?php

namespace App\Http\Controllers;

class PanelController extends Controller
{
    public function inicio()
    {
        $usuario = auth()->user();
        $rolesDelUsuario = $usuario->roles->pluck('nombre')->all();

        $modulos = collect([
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Usuarios, roles y configuración del sistema.',
                'icono' => '🛠️',
                'ruta' => 'administrador.panel',
                'roles' => ['ADMINISTRADOR'],
            ],
            [
                'nombre' => 'Caja de recibos',
                'descripcion' => 'Cajas y turnos de caja.',
                'icono' => '🗃️',
                'ruta' => 'caja.panel',
                'roles' => ['ADMINISTRADOR', 'CAJERO'],
            ],

            // Próximos módulos: Recibos, Inventario, Créditos, Auditoría
        ])->filter(fn ($modulo) => array_intersect($modulo['roles'], $rolesDelUsuario));

        return view('panel.inicio', compact('modulos', 'rolesDelUsuario'));
    }
}