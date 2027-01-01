<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Almacen;
use App\Servicios\InventarioServicio;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MovimientoController extends Controller
{
    public function __construct(private InventarioServicio $inventario)
    {
    }

    // Historial de movimientos
    public function listar(Request $solicitud)
    {
        $consulta = DB::table('movimientos_inventario as m')
            ->join('tipos_movimiento_inventario as t', 't.id', '=', 'm.tipo_movimiento_id')
            ->join('almacenes as a', 'a.id', '=', 'm.almacen_id')
            ->join('productos_glp as p', 'p.id', '=', 'm.producto_id')
            ->leftJoin('usuarios as u', 'u.id', '=', 'm.usuario_id')
            ->select(
                'm.id',
                'm.fecha_hora',
                'm.cantidad',
                'm.estado_garrafa',
                'm.nro_documento_referencia',
                'm.motivo_descripcion',
                't.descripcion as tipo',
                't.signo',
                'a.codigo as almacen_codigo',
                'a.nombre as almacen_nombre',
                'p.descripcion as producto',
                'p.capacidad_kg',
                'u.nombre as usuario'
            )
            ->orderByDesc('m.fecha_hora')
            ->orderByDesc('m.id');

        if ($solicitud->filled('almacen_id')) {
            $consulta->where('m.almacen_id', $solicitud->input('almacen_id'));
        }

        if ($solicitud->filled('producto_id')) {
            $consulta->where('m.producto_id', $solicitud->input('producto_id'));
        }

        $movimientos = $consulta->paginate(15)->withQueryString();
        $almacenes = Almacen::orderBy('codigo')->get();
        $productos = DB::table('productos_glp')->orderBy('descripcion')->get();

        return view('inventario.movimientos.listar', compact('movimientos', 'almacenes', 'productos'));
    }

    // INGRESO
    public function formularioIngreso()
    {
        return view('inventario.movimientos.ingreso', $this->datosFormulario());
    }

    public function guardarIngreso(Request $solicitud): RedirectResponse
    {
        $datos = $solicitud->validate([
            'almacen_id' => ['required', 'integer', $this->almacenActivo()],
            'producto_id' => ['required', 'integer', 'exists:productos_glp,id'],
            'estado_garrafa' => ['required', Rule::in(array_keys(InventarioServicio::ESTADOS))],
            'cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'nro_documento_referencia' => ['nullable', 'string', 'max:50'],
            'motivo_descripcion' => ['nullable', 'string', 'max:500'],
        ], $this->mensajes());

        try {
            DB::transaction(function () use ($datos) {
                $this->inventario->registrar(
                    'INGRESO',
                    (int) $datos['almacen_id'],
                    (int) $datos['producto_id'],
                    $datos['estado_garrafa'],
                    (int) $datos['cantidad'],
                    auth()->id(),
                    $datos['nro_documento_referencia'] ?? null,
                    $datos['motivo_descripcion'] ?? null
                );
            });
        } catch (DomainException $error) {
            return back()->withInput()->withErrors(['cantidad' => $error->getMessage()]);
        }

        return redirect()
            ->route('inventario.movimientos.listar')
            ->with('exito', 'Ingreso registrado correctamente.');
    }

    // TRASPASO
    public function formularioTraspaso()
    {
        return view('inventario.movimientos.traspaso', $this->datosFormulario());
    }

    public function guardarTraspaso(Request $solicitud): RedirectResponse
    {
        $datos = $solicitud->validate([
            'origen_id' => ['required', 'integer', $this->almacenActivo()],
            'destino_id' => ['required', 'integer', 'different:origen_id', $this->almacenActivo()],
            'producto_id' => ['required', 'integer', 'exists:productos_glp,id'],
            'estado_garrafa' => ['required', Rule::in(array_keys(InventarioServicio::ESTADOS))],
            'cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'motivo_descripcion' => ['nullable', 'string', 'max:500'],
        ], $this->mensajes());

        // Las dos patas del traspaso comparten la misma referencia
        $referencia = 'TR-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4));

        try {
            DB::transaction(function () use ($datos, $referencia) {
                $this->inventario->registrar(
                    'TRASPASO_SALIDA',
                    (int) $datos['origen_id'],
                    (int) $datos['producto_id'],
                    $datos['estado_garrafa'],
                    (int) $datos['cantidad'],
                    auth()->id(),
                    $referencia,
                    $datos['motivo_descripcion'] ?? null
                );

                $this->inventario->registrar(
                    'TRASPASO_ENTRADA',
                    (int) $datos['destino_id'],
                    (int) $datos['producto_id'],
                    $datos['estado_garrafa'],
                    (int) $datos['cantidad'],
                    auth()->id(),
                    $referencia,
                    $datos['motivo_descripcion'] ?? null
                );
            });
        } catch (DomainException $error) {
            return back()->withInput()->withErrors(['cantidad' => $error->getMessage()]);
        }

        return redirect()
            ->route('inventario.movimientos.listar')
            ->with('exito', "Traspaso {$referencia} registrado correctamente.");
    }

    // AJUSTE / MERMA
    public function formularioAjuste()
    {
        return view('inventario.movimientos.ajuste', $this->datosFormulario());
    }

    public function guardarAjuste(Request $solicitud): RedirectResponse
    {
        $datos = $solicitud->validate([
            'tipo' => ['required', Rule::in(array_keys(InventarioServicio::TIPOS_AJUSTE))],
            'almacen_id' => ['required', 'integer', $this->almacenActivo()],
            'producto_id' => ['required', 'integer', 'exists:productos_glp,id'],
            'estado_garrafa' => ['required', Rule::in(array_keys(InventarioServicio::ESTADOS))],
            'cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'motivo_descripcion' => ['required', 'string', 'max:500'],
        ], $this->mensajes());

        try {
            DB::transaction(function () use ($datos) {
                $this->inventario->registrar(
                    $datos['tipo'],
                    (int) $datos['almacen_id'],
                    (int) $datos['producto_id'],
                    $datos['estado_garrafa'],
                    (int) $datos['cantidad'],
                    auth()->id(),
                    null,
                    $datos['motivo_descripcion']
                );
            });
        } catch (DomainException $error) {
            return back()->withInput()->withErrors(['cantidad' => $error->getMessage()]);
        }

        return redirect()
            ->route('inventario.movimientos.listar')
            ->with('exito', 'Ajuste registrado correctamente.');
    }

    private function datosFormulario(): array
    {
        return [
            'almacenes' => Almacen::where('activo', 1)->orderBy('codigo')->get(),
            'productos' => DB::table('productos_glp')->orderBy('descripcion')->get(),
        ];
    }

    private function almacenActivo()
    {
        return Rule::exists('almacenes', 'id')->where('activo', 1);
    }

    private function mensajes(): array
    {
        return [
            'almacen_id.required' => 'Selecciona el almacén.',
            'almacen_id.exists' => 'El almacén no existe o está deshabilitado.',
            'origen_id.required' => 'Selecciona el almacén de origen.',
            'origen_id.exists' => 'El almacén de origen no existe o está deshabilitado.',
            'destino_id.required' => 'Selecciona el almacén de destino.',
            'destino_id.exists' => 'El almacén de destino no existe o está deshabilitado.',
            'destino_id.different' => 'El almacén de destino debe ser distinto al de origen.',
            'producto_id.required' => 'Selecciona el producto.',
            'producto_id.exists' => 'El producto no existe.',
            'estado_garrafa.required' => 'Selecciona el estado de las garrafas.',
            'cantidad.required' => 'Ingresa la cantidad.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser de al menos 1.',
            'tipo.required' => 'Selecciona el tipo de ajuste.',
            'motivo_descripcion.required' => 'Escribe el motivo del ajuste.',
        ];
    }
}