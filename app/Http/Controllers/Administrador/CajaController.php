<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrador\GuardarCajaRequest;
use App\Models\Caja;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;

class CajaController extends Controller
{
    public function listar()
    {
        $cajas = Caja::with('chofer')->orderBy('codigo')->paginate(10);

        return view('administrador.cajas.listar', compact('cajas'));
    }

    public function crear()
    {
        $choferes = $this->choferes();

        return view('administrador.cajas.crear', compact('choferes'));
    }

    public function guardar(GuardarCajaRequest $solicitud): RedirectResponse
    {
        $datos = $solicitud->validated();

        $caja = Caja::create([
            'codigo' => strtoupper($datos['codigo']),
            'nombre' => $datos['nombre'],
            'chofer_id' => $datos['chofer_id'],
            'activo' => true,
        ]);

        return redirect()
            ->route('administrador.cajas.listar')
            ->with('exito', "Caja {$caja->codigo} creada correctamente.");
    }

    public function editar(Caja $caja)
    {
        $choferes = $this->choferes($caja->chofer_id);

        return view('administrador.cajas.editar', compact('caja', 'choferes'));
    }

    public function actualizar(GuardarCajaRequest $solicitud, Caja $caja): RedirectResponse
    {
        $datos = $solicitud->validated();

        $caja->update([
            'codigo' => strtoupper($datos['codigo']),
            'nombre' => $datos['nombre'],
            'chofer_id' => $datos['chofer_id'],
        ]);

        return redirect()
            ->route('administrador.cajas.listar')
            ->with('exito', 'Caja actualizada correctamente.');
    }

    public function cambiarEstado(Caja $caja): RedirectResponse
    {
        $caja->activo = ! $caja->activo;
        $caja->save();

        $mensaje = $caja->activo ? 'Caja habilitada.' : 'Caja deshabilitada.';

        return back()->with('exito', $mensaje);
    }

    // Usuarios con rol CHOFER y habilitados (al editar se incluye el chofer actual de la caja)
    private function choferes(?int $incluirId = null)
    {
        return Usuario::query()
            ->whereHas('roles', fn ($consulta) => $consulta->where('nombre', 'CHOFER'))
            ->where(function ($consulta) use ($incluirId) {
                $consulta->where('activo', 1);

                if ($incluirId) {
                    $consulta->orWhere('id', $incluirId);
                }
            })
            ->orderBy('nombre')
            ->get();
    }
}