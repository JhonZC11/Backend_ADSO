<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Caja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    // GET /api/cajas  (historial de turnos, el más reciente primero)
    public function index()
    {
        return response()->json(
            Caja::orderByDesc('fecha')->orderByDesc('turno')->get()
                ->map(fn ($c) => $this->formatear($c))
        );
    }

    // GET /api/cajas/estado/{fecha}
    // -> la caja abierta en este momento (de cualquier día) y los turnos ya cerrados de {fecha}
    public function estado($fecha)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return response()->json(['message' => 'Fecha inválida'], 422);
        }

        $abierta = Caja::where('estado', 'abierta')->first();

        $turnosHoy = Caja::whereDate('fecha', $fecha)
            ->where('estado', 'cerrada')
            ->orderBy('turno')
            ->get()
            ->map(fn ($c) => $this->formatear($c))
            ->values();

        return response()->json([
            'abierta'    => $abierta ? $this->formatear($abierta) : null,
            'turnos_hoy' => $turnosHoy,
        ]);
    }

    // POST /api/cajas  (abrir un turno con su base de cambio)
    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'        => 'required|date_format:Y-m-d',
            'base_inicial' => 'required|numeric|min:0',
        ]);

        if (Caja::where('estado', 'abierta')->exists()) {
            return response()->json([
                'message' => 'Ya hay una caja abierta. Ciérrela antes de abrir otro turno.',
            ], 422);
        }

        $caja = DB::transaction(function () use ($data) {
            // Las ventas del turno serán las que se registren DESPUÉS de este momento
            $desde = (int) DB::table('ventas')->max('id');
            $turno = Caja::whereDate('fecha', $data['fecha'])->count() + 1;

            return Caja::create([
                'fecha'          => $data['fecha'],
                'turno'          => $turno,
                'estado'         => 'abierta',
                'base_inicial'   => $data['base_inicial'],
                'venta_id_desde' => $desde,
                'abierta_at'     => now(),
            ]);
        });

        return response()->json([
            'message' => 'Caja abierta correctamente',
            'data'    => $this->formatear($caja),
        ], 201);
    }

    // POST /api/cajas/{id}/cerrar  (cuadre del turno)
    public function cerrar(Request $request, $id)
    {
        $caja = Caja::findOrFail($id);

        if ($caja->estado === 'cerrada') {
            return response()->json(['message' => 'Esta caja ya fue cerrada'], 422);
        }

        $data = $request->validate([
            'efectivo_fisico' => 'required|numeric|min:0',
            'notas'           => 'nullable|string',
        ]);

        // Se fija el límite del turno y se suma el rango, todo en el servidor
        $hasta = (int) DB::table('ventas')->max('id');
        [$totalVentas, $numVentas] = $this->ventasDelTurno($caja->venta_id_desde, $hasta);

        $esperado = (float) $caja->base_inicial + $totalVentas;
        $fisico   = (float) $data['efectivo_fisico'];

        $caja->update([
            'estado'          => 'cerrada',
            'venta_id_hasta'  => $hasta,
            'total_ventas'    => $totalVentas,
            'num_ventas'      => $numVentas,
            'esperado'        => $esperado,
            'efectivo_fisico' => $fisico,
            'diferencia'      => round($fisico - $esperado, 2),
            'notas'           => $data['notas'] ?? null,
            'cerrada_at'      => now(),
        ]);

        return response()->json([
            'message' => 'Caja cerrada correctamente',
            'data'    => $this->formatear($caja->fresh()),
        ]);
    }

    // Suma las ventas de un turno por rango de id (solo lee; no modifica la tabla ventas)
    private function ventasDelTurno(int $desde, ?int $hasta = null): array
    {
        $armar = function () use ($desde, $hasta) {
            $q = DB::table('ventas')->where('id', '>', $desde);
            if ($hasta !== null) {
                $q->where('id', '<=', $hasta);
            }
            return $q;
        };

        return [(float) $armar()->sum('total'), (int) $armar()->count()];
    }

    private function formatear(Caja $c): array
    {
        if ($c->estado === 'abierta') {
            // Turno abierto: los números se calculan en vivo
            [$totalVentas, $numVentas] = $this->ventasDelTurno($c->venta_id_desde);
            $esperado = (float) $c->base_inicial + $totalVentas;
        } else {
            // Turno cerrado: se muestra la foto guardada al cerrar
            $totalVentas = (float) $c->total_ventas;
            $numVentas   = (int) $c->num_ventas;
            $esperado    = (float) $c->esperado;
        }

        return [
            'id'              => $c->id,
            'fecha'           => $c->fecha->format('Y-m-d'),
            'turno'           => $c->turno,
            'estado'          => $c->estado,
            'base_inicial'    => $c->base_inicial,
            'total_ventas'    => $totalVentas,
            'num_ventas'      => $numVentas,
            'esperado'        => $esperado,
            'efectivo_fisico' => $c->efectivo_fisico,
            'diferencia'      => $c->diferencia,
            'notas'           => $c->notas,
            'abierta_at'      => $c->abierta_at,
            'cerrada_at'      => $c->cerrada_at,
        ];
    }
}
