<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrador\GuardarListaPrecioRequest;
use App\Models\ListaPrecio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ListaPrecioController extends Controller
{
    public function listar()
    {
        $listas = ListaPrecio::with('detalles')->orderBy('codigo')->paginate(10);
        $productos = DB::table('productos_glp')->get()->keyBy('id');

        return view('administrador.listas_precios.listar', compact('listas', 'productos'));
    }

    public function crear()
    {
        $productos = DB::table('productos_glp')->orderBy('descripcion')->get();
        $precios = collect();

        return view('administrador.listas_precios.crear', compact('productos', 'precios'));
    }

    public function guardar(GuardarListaPrecioRequest $solicitud): RedirectResponse
    {
        $datos = $solicitud->validated();

        $lista = DB::transaction(function () use ($datos) {
            $lista = ListaPrecio::create([
                'codigo' => strtoupper($datos['codigo']),
                'nombre' => $datos['nombre'],
                'activo' => true,
            ]);

            foreach ($datos['precios'] as $productoId => $precio) {
                $lista->detalles()->create([
                    'producto_id' => (int) $productoId,
                    'precio_contado' => round((float) $precio['contado'], 2),
                    'precio_credito' => round((float) $precio['credito'], 2),
                ]);
            }

            return $lista;
        });

        return redirect()
            ->route('administrador.listas.listar')
            ->with('exito', "Lista de precios {$lista->codigo} creada correctamente.");
    }

    public function editar(ListaPrecio $lista)
    {
        $productos = DB::table('productos_glp')->orderBy('descripcion')->get();
        $precios = $lista->detalles()->get()->keyBy('producto_id');

        return view('administrador.listas_precios.editar', compact('lista', 'productos', 'precios'));
    }

    public function actualizar(GuardarListaPrecioRequest $solicitud, ListaPrecio $lista): RedirectResponse
    {
        $datos = $solicitud->validated();

        DB::transaction(function () use ($datos, $lista) {
            $lista->update([
                'codigo' => strtoupper($datos['codigo']),
                'nombre' => $datos['nombre'],
            ]);

            foreach ($datos['precios'] as $productoId => $precio) {
                $lista->detalles()->updateOrCreate(
                    ['producto_id' => (int) $productoId],
                    [
                        'precio_contado' => round((float) $precio['contado'], 2),
                        'precio_credito' => round((float) $precio['credito'], 2),
                    ]
                );
            }
        });

        return redirect()
            ->route('administrador.listas.listar')
            ->with('exito', 'Lista de precios actualizada correctamente.');
    }

    public function cambiarEstado(ListaPrecio $lista): RedirectResponse
    {
        $lista->activo = ! $lista->activo;
        $lista->save();

        $mensaje = $lista->activo ? 'Lista de precios habilitada.' : 'Lista de precios deshabilitada.';

        return back()->with('exito', $mensaje);
    }
}