<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use App\Models\Caja;
use App\Models\PrecioRendicion;
use App\Models\TurnoCaja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TurnoCajaController extends Controller
{
    public function listar()
    {
        $usuario = auth()->user();

        $consulta = TurnoCaja::with(['cajero', 'caja.chofer'])->orderByDesc('fecha_apertura');

        // El cajero ve solo los turnos que abrió; el administrador ve todos
        if (! $usuario->tieneRol('ADMINISTRADOR')) {
            $consulta->where('cajero_id', $usuario->id);
        }

        $turnos = $consulta->paginate(10);

        return view('caja.turnos.listar', compact('turnos'));
    }

    public function abrir()
    {
        // Cajas habilitadas que no tienen un turno abierto
        $cajas = Caja::with('chofer')
            ->where('activo', 1)
            ->whereNotIn('id', TurnoCaja::select('caja_id')
                ->where('estado', 'ABIERTO')
                ->whereNotNull('caja_id'))
            ->orderBy('codigo')
            ->get();

        return view('caja.turnos.abrir', compact('cajas'));
    }

    public function guardar(Request $solicitud): RedirectResponse
    {
        $datos = $solicitud->validate([
            'caja_id' => ['required', 'integer', 'exists:cajas,id'],
            'fecha_apertura' => ['required', 'date', 'before_or_equal:tomorrow'],
        ], [
            'caja_id.required' => 'Selecciona la caja que vas a abrir.',
            'caja_id.exists' => 'La caja seleccionada no existe.',
            'fecha_apertura.required' => 'Selecciona la fecha de apertura.',
            'fecha_apertura.date' => 'La fecha de apertura no es válida.',
            'fecha_apertura.before_or_equal' => 'Solo puedes abrir la caja hasta el día siguiente.',
        ]);

        $caja = Caja::findOrFail($datos['caja_id']);

        if (! $caja->activo) {
            return back()->withInput()->withErrors(['caja_id' => 'Esa caja está deshabilitada.']);
        }

        $yaEstaAbierta = TurnoCaja::where('caja_id', $caja->id)
            ->where('estado', 'ABIERTO')
            ->exists();

        if ($yaEstaAbierta) {
            return back()->withInput()->withErrors(['caja_id' => 'Esa caja ya está abierta.']);
        }

        // Hoy o días anteriores: fecha elegida con la hora actual.
        // Mañana: se abre desde el inicio de ese día.
        $fechaElegida = Carbon::parse($datos['fecha_apertura']);

        $fechaApertura = $fechaElegida->isFuture()
            ? $fechaElegida->startOfDay()
            : $fechaElegida->setTimeFrom(now());

        TurnoCaja::create([
            'caja_id' => $caja->id,
            'cajero_id' => auth()->id(),
            'fecha_apertura' => $fechaApertura,
            'monto_apertura' => 0, // Los choferes no reciben monto de apertura
            'estado' => 'ABIERTO',
        ]);

        return redirect()
            ->route('caja.turnos.listar')
            ->with('exito', "Caja {$caja->codigo} abierta correctamente.");
    }

    public function formularioCerrar(TurnoCaja $turno)
    {
        $this->autorizarAcceso($turno);
        abort_unless($turno->estado === 'ABIERTO', 404);

        $turno->load('caja.chofer');

        return view('caja.turnos.cerrar', compact('turno'));
    }

    public function cerrar(Request $solicitud, TurnoCaja $turno): RedirectResponse
    {
        $this->autorizarAcceso($turno);
        abort_unless($turno->estado === 'ABIERTO', 404);

        // No se puede cerrar una caja antes de su fecha de apertura
        if (now()->lt($turno->fecha_apertura)) {
            return back()->withErrors([
                'monto_cierre_declarado' => 'No puedes cerrar la caja antes de su fecha de apertura ('
                    .$turno->fecha_apertura->format('d/m/Y').').',
            ]);
        }

        $datos = $solicitud->validate([
            'monto_cierre_declarado' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ], [
            'monto_cierre_declarado.required' => 'Ingresa el efectivo que contaste en caja.',
            'monto_cierre_declarado.numeric' => 'El monto debe ser un número.',
            'monto_cierre_declarado.min' => 'El monto no puede ser negativo.',
        ]);

        $turno->update([
            'fecha_cierre' => now(),
            'monto_cierre_declarado' => $datos['monto_cierre_declarado'],
            'estado' => 'CERRADO',
        ]);

        return redirect()
            ->route('caja.turnos.arqueo', $turno)
            ->with('exito', 'Caja cerrada correctamente. Revisa el arqueo.');
    }

    public function arqueo(TurnoCaja $turno)
    {
        $this->autorizarAcceso($turno);

        $turno->load(['cajero', 'caja.chofer', 'caja.almacen']);

        $arqueo = $this->calcularArqueo($turno);

        return view('caja.turnos.arqueo', array_merge(['turno' => $turno], $arqueo));
    }

    public function confirmarArqueo(TurnoCaja $turno): RedirectResponse
    {
        // Solo el administrador da por bueno un arqueo
        abort_unless(auth()->user()->tieneRol('ADMINISTRADOR'), 403);
        abort_unless($turno->estado === 'CERRADO', 404);

        $turno->update(['estado' => 'ARQUEADO']);

        return redirect()
            ->route('caja.turnos.arqueo', $turno)
            ->with('exito', 'Arqueo confirmado.');
    }

    private function autorizarAcceso(TurnoCaja $turno): void
    {
        $usuario = auth()->user();

        $esDueno = (int) $turno->cajero_id === (int) $usuario->id;

        abort_unless($esDueno || $usuario->tieneRol('ADMINISTRADOR'), 403);
    }

    // Devuelve la primera columna de la lista que exista en la tabla
    private function primeraColumna(array $existentes, array $candidatas): ?string
    {
        foreach ($candidatas as $candidata) {
            if (in_array($candidata, $existentes, true)) {
                return $candidata;
            }
        }

        return null;
    }

    // Suma todo lo que generó recibo en el turno; el chofer es el de la caja
    private function calcularArqueo(TurnoCaja $turno): array
    {
        $nombreChofer = $turno->caja?->chofer?->nombre ?? 'Sin chofer asignado';

        // En la tabla, el total del recibo se llama total_monto
        $consulta = DB::table('ventas_recibos as v')
            ->where('v.turno_caja_id', $turno->id)
            ->select('v.*', DB::raw('v.total_monto as total_venta'))
            ->orderBy('v.fecha_hora');

        // Nombre del cliente: se detecta la columna de nombre de la tabla clientes
        $columnaCliente = $this->primeraColumna(Schema::getColumnListing('clientes'), [
            'razon_social', 'nombre_completo', 'nombre', 'nombres',
        ]);

        if ($columnaCliente) {
            $consulta
                ->leftJoin('clientes as cl', 'cl.id', '=', 'v.cliente_id')
                ->addSelect(DB::raw("cl.`{$columnaCliente}` as cliente"));
        }

        $recibos = $consulta->get();

        $recibos->each(fn ($recibo) => $recibo->chofer = $nombreChofer);

        $emitidos = $recibos->where('estado_venta', 'EMITIDA');
        $anulados = $recibos->where('estado_venta', 'ANULADA');

        $totalContado = (float) $emitidos->where('tipo_venta', 'CONTADO')->sum('total_venta');
        $totalCredito = (float) $emitidos->where('tipo_venta', 'CREDITO')->sum('total_venta');

        $porChofer = $emitidos
            ->groupBy('chofer')
            ->map(fn ($grupo) => [
                'cantidad' => $grupo->count(),
                'contado' => (float) $grupo->where('tipo_venta', 'CONTADO')->sum('total_venta'),
                'credito' => (float) $grupo->where('tipo_venta', 'CREDITO')->sum('total_venta'),
            ]);

        // Los tercerizados rinden con el precio de rendición; el resto, con lo que vendió
        $esTercerizado = (bool) $turno->caja?->esTercerizada();
        $avisos = [];
        $rendicion = null;

        if ($esTercerizado) {
            $rendicion = $this->calcularRendicion($turno, $totalContado, $avisos);
        }

        $efectivoEsperado = (float) $turno->monto_apertura
            + ($rendicion ? $rendicion['total'] : $totalContado);

        $diferencia = $turno->monto_cierre_declarado !== null
            ? (float) $turno->monto_cierre_declarado - $efectivoEsperado
            : null;

        return compact(
            'recibos',
            'anulados',
            'totalContado',
            'totalCredito',
            'porChofer',
            'efectivoEsperado',
            'diferencia',
            'esTercerizado',
            'rendicion',
            'avisos'
        );
    }

    // Garrafas vendidas al contado x precio de rendición vigente en la fecha de apertura del turno
    private function calcularRendicion(TurnoCaja $turno, float $totalContado, array &$avisos): ?array
    {
        $columnas = Schema::getColumnListing('detalle_ventas');

        $colVenta = $this->primeraColumna($columnas, ['venta_id', 'venta_recibo_id', 'recibo_id', 'id_venta']);
        $colProducto = $this->primeraColumna($columnas, ['producto_id']);
        $colCantidad = $this->primeraColumna($columnas, ['cantidad']);

        if (! $colVenta || ! $colProducto || ! $colCantidad) {
            $avisos[] = 'No pude leer las garrafas vendidas de la tabla detalle_ventas, por eso el arqueo usa el precio '
                .'de venta normal. Columnas encontradas: '.implode(', ', $columnas);

            return null;
        }

        $cantidades = DB::table('detalle_ventas as d')
            ->join('ventas_recibos as v', 'v.id', '=', "d.{$colVenta}")
            ->where('v.turno_caja_id', $turno->id)
            ->where('v.estado_venta', 'EMITIDA')
            ->where('v.tipo_venta', 'CONTADO')
            ->groupBy("d.{$colProducto}")
            ->selectRaw("d.`{$colProducto}` as producto_id, SUM(d.`{$colCantidad}`) as cantidad")
            ->get()
            ->pluck('cantidad', 'producto_id');

        $fecha = $turno->fecha_apertura->toDateString();
        $detalle = [];
        $total = 0.0;
        $garrafas = 0;

        foreach (DB::table('productos_glp')->orderBy('descripcion')->get() as $producto) {
            $precio = PrecioRendicion::vigente((int) $producto->id, $fecha);

            if (! $precio) {
                $avisos[] = 'No hay un precio de rendición vigente para el '
                    .Carbon::parse($fecha)->format('d/m/Y')
                    .". Regístralo en Administrador → Precios de rendición. Mientras tanto se usa el precio de venta normal.";

                return null;
            }

            $cantidad = (int) ($cantidades[$producto->id] ?? 0);
            $subtotal = $cantidad * (float) $precio->precio;

            $detalle[] = [
                'producto' => $producto->descripcion.' ('.$producto->capacidad_kg.')',
                'cantidad' => $cantidad,
                'precio_venta' => (float) $producto->precio_venta_contado,
                'precio_rendicion' => (float) $precio->precio,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
            $garrafas += $cantidad;
        }

        return [
            'fecha' => $fecha,
            'detalle' => $detalle,
            'garrafas' => $garrafas,
            'total' => $total,
            'ganancia' => $totalContado - $total,
        ];
    }
}