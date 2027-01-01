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
            [
                'nombre' => 'Inventario',
                'descripcion' => 'Existencias, movimientos y kardex de garrafas.',
                'icono' => '📦',
                'ruta' => 'inventario.panel',
                'roles' => ['ADMINISTRADOR', 'PLATAFORMERO'],
            ],

            // Próximos módulos: Consola de recibos, Créditos, Auditoría
        ])->filter(fn ($modulo) => array_intersect($modulo['roles'], $rolesDelUsuario));

        return view('panel.inicio', compact('modulos', 'rolesDelUsuario'));
    }
}