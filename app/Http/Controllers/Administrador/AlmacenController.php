<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrador\GuardarAlmacenRequest;
use App\Models\Almacen;
use Illuminate\Http\RedirectResponse;

class AlmacenController extends Controller
{
    public function listar()
    {
        $almacenes = Almacen::orderBy('codigo')->paginate(10);

        return view('administrador.almacenes.listar', compact('almacenes'));
    }

    public function crear()
    {
        return view('administrador.almacenes.crear');
    }

    public function guardar(GuardarAlmacenRequest $solicitud): RedirectResponse
    {
        $datos = $solicitud->validated();

        $almacen = Almacen::create([
            'codigo' => strtoupper($datos['codigo']),
            'nombre' => $datos['nombre'],
            'tipo' => $datos['tipo'],
            'placa' => $this->placaSegunTipo($datos),
            'activo' => true,
        ]);

        return redirect()
            ->route('administrador.almacenes.listar')
            ->with('exito', "Almacén {$almacen->codigo} creado correctamente.");
    }

    public function editar(Almacen $almacen)
    {
        return view('administrador.almacenes.editar', compact('almacen'));
    }

    public function actualizar(GuardarAlmacenRequest $solicitud, Almacen $almacen): RedirectResponse
    {
        $datos = $solicitud->validated();

        $almacen->update([
            'codigo' => strtoupper($datos['codigo']),
            'nombre' => $datos['nombre'],
            'tipo' => $datos['tipo'],
            'placa' => $this->placaSegunTipo($datos),
        ]);

        return redirect()
            ->route('administrador.almacenes.listar')
            ->with('exito', 'Almacén actualizado correctamente.');
    }

    public function cambiarEstado(Almacen $almacen): RedirectResponse
    {
        $almacen->activo = ! $almacen->activo;
        $almacen->save();

        $mensaje = $almacen->activo ? 'Almacén habilitado.' : 'Almacén deshabilitado.';

        return back()->with('exito', $mensaje);
    }

    // Solo los camiones guardan placa; los almacenes de la empresa quedan sin placa
    private function placaSegunTipo(array $datos): ?string
    {
        $esCamion = array_key_exists($datos['tipo'], Almacen::TIPOS_CAMION);

        if (! $esCamion || ! filled($datos['placa'] ?? null)) {
            return null;
        }

        return strtoupper($datos['placa']);
    }
}