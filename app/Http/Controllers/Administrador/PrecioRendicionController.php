<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrador\GuardarPrecioRendicionRequest;
use App\Models\PrecioRendicion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PrecioRendicionController extends Controller
{
    public function listar()
    {
        $precios = PrecioRendicion::orderByDesc('desde')->orderByDesc('id')->paginate(10);
        $productos = DB::table('productos_glp')->get()->keyBy('id');

        return view('administrador.precios_rendicion.listar', compact('precios', 'productos'));
    }

    public function crear()
    {
        $productos = DB::table('productos_glp')->orderBy('descripcion')->get();

        return view('administrador.precios_rendicion.crear', [
            'productos' => $productos,
            'precio' => null,
        ]);
    }

    public function guardar(GuardarPrecioRendicionRequest $solicitud): RedirectResponse
    {
        $datos = $solicitud->validated();

        $desde = Carbon::parse($datos['desde'])->startOfDay();
        $hasta = $datos['vigencia'] === 'RANGO' ? Carbon::parse($datos['hasta'])->startOfDay() : null;

        $analisis = $this->analizarVigencia((int) $datos['producto_id'], $desde, $hasta, null);

        if ($analisis['error']) {
            return back()->withInput()->withErrors(['desde' => $analisis['error']]);
        }

        DB::transaction(function () use ($datos, $desde, $hasta, $analisis) {
            foreach ($analisis['cerrar'] as [$anterior, $fechaFinal]) {
                $anterior->update(['hasta' => $fechaFinal]);
            }

            PrecioRendicion::create([
                'producto_id' => $datos['producto_id'],
                'precio' => round((float) $datos['precio'], 2),
                'desde' => $desde,
                'hasta' => $hasta,
                'observacion' => $datos['observacion'] ?? null,
                'activo' => true,
                'usuario_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('administrador.precios.listar')
            ->with('exito', 'Precio de rendición registrado.'.$this->avisoCierre($analisis));
    }

    public function editar(PrecioRendicion $precio)
    {
        $productos = DB::table('productos_glp')->orderBy('descripcion')->get();

        return view('administrador.precios_rendicion.editar', compact('productos', 'precio'));
    }

    public function actualizar(GuardarPrecioRendicionRequest $solicitud, PrecioRendicion $precio): RedirectResponse
    {
        $datos = $solicitud->validated();

        $desde = Carbon::parse($datos['desde'])->startOfDay();
        $hasta = $datos['vigencia'] === 'RANGO' ? Carbon::parse($datos['hasta'])->startOfDay() : null;

        $analisis = $this->analizarVigencia((int) $datos['producto_id'], $desde, $hasta, $precio->id);

        if ($analisis['error']) {
            return back()->withInput()->withErrors(['desde' => $analisis['error']]);
        }

        DB::transaction(function () use ($datos, $desde, $hasta, $analisis, $precio) {
            foreach ($analisis['cerrar'] as [$anterior, $fechaFinal]) {
                $anterior->update(['hasta' => $fechaFinal]);
            }

            $precio->update([
                'producto_id' => $datos['producto_id'],
                'precio' => round((float) $datos['precio'], 2),
                'desde' => $desde,
                'hasta' => $hasta,
                'observacion' => $datos['observacion'] ?? null,
            ]);
        });

        return redirect()
            ->route('administrador.precios.listar')
            ->with('exito', 'Precio de rendición actualizado.'.$this->avisoCierre($analisis));
    }

    public function cambiarEstado(PrecioRendicion $precio): RedirectResponse
    {
        // Al habilitar de nuevo un precio, no debe cruzarse con otro activo
        if (! $precio->activo) {
            $analisis = $this->analizarVigencia($precio->producto_id, $precio->desde->copy(), $precio->hasta?->copy(), $precio->id);

            if ($analisis['error']) {
                return back()->withErrors(['estado' => $analisis['error']]);
            }
        }

        $precio->activo = ! $precio->activo;
        $precio->save();

        return back()->with('exito', $precio->activo ? 'Precio habilitado.' : 'Precio deshabilitado.');
    }

    private function avisoCierre(array $analisis): string
    {
        if (empty($analisis['cerrar'])) {
            return '';
        }

        $fechaFinal = $analisis['cerrar'][0][1];

        return ' El precio indefinido anterior se cerró el '.$fechaFinal->format('d/m/Y').'.';
    }

    // Revisa que las fechas no se crucen con otros precios activos del mismo producto.
    // Si el nuevo precio es indefinido y el anterior también lo era, el anterior se cierra el día previo.
    private function analizarVigencia(int $productoId, Carbon $desde, ?Carbon $hasta, ?int $ignorarId): array
    {
        $existentes = PrecioRendicion::where('producto_id', $productoId)
            ->where('activo', 1)
            ->when($ignorarId, fn ($consulta) => $consulta->where('id', '!=', $ignorarId))
            ->get();

        $limiteNuevo = $hasta ?? Carbon::create(9999, 12, 31);
        $cerrar = [];

        foreach ($existentes as $existente) {
            $seCruza = $existente->desde->lte($limiteNuevo)
                && ($existente->hasta === null || $existente->hasta->gte($desde));

            if (! $seCruza) {
                continue;
            }

            // Caso normal: la empresa cambia el precio "de ahora en adelante"
            if ($hasta === null && $existente->hasta === null && $existente->desde->lt($desde)) {
                $cerrar[] = [$existente, $desde->copy()->subDay()];
                continue;
            }

            $vigencia = $existente->desde->format('d/m/Y').' al '
                .($existente->hasta ? $existente->hasta->format('d/m/Y') : 'sin fecha final');

            return [
                'error' => 'Las fechas se cruzan con el precio de Bs '.number_format($existente->precio, 2)
                    ." vigente del {$vigencia}. Cambia las fechas o ponle fecha final a ese precio.",
                'cerrar' => [],
            ];
        }

        return ['error' => null, 'cerrar' => $cerrar];
    }
}