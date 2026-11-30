<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LiquidacionNomina;
use App\Models\Procesos;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LiquidacionNominaController extends Controller
{
    // GET /api/nomina/pendientes?fecha_inicio=&fecha_fin=&operario_id=
    // Vista previa: procesos sin liquidar, agrupados por operario
    public function pendientes(Request $request)
    {
        $data = $request->validate([
            'fecha_inicio' => 'required|date_format:Y-m-d',
            'fecha_fin'    => 'required|date_format:Y-m-d|after_or_equal:fecha_inicio',
            'operario_id'  => 'nullable|integer',
        ]);

        $operarios = DB::table('operarios')
            ->when($data['operario_id'] ?? null, fn ($q, $id) => $q->where('id', $id))
            ->orderBy('nombre')
            ->get();

        $resultado = [];

        foreach ($operarios as $operario) {
            $enPeriodo = $this->procesosPendientes($operario, $data['fecha_inicio'], $data['fecha_fin'], false)
                ->orderBy('fecha_proceso')->orderBy('id')->get();

            // Procesos anteriores al período que nunca se liquidaron (registrados tarde o históricos)
            $rezagados = $this->baseProcesos($operario)
                ->whereDate('fecha_proceso', '<', $data['fecha_inicio'])
                ->orderBy('fecha_proceso')->orderBy('id')->get();

            if ($enPeriodo->isEmpty() && $rezagados->isEmpty()) {
                continue;
            }

            $resultado[] = [
                'operario_id'                => $operario->id,
                'operario_identificacion'    => $operario->identificacion ?? null,
                'operario_nombre'            => $this->nombreOperario($operario),
                'total_procesos'             => $enPeriodo->count(),
                'total_kg_procesados'        => round($enPeriodo->sum('kg_procesar'), 2),
                'total_kg_resultantes'       => round($enPeriodo->sum('kg_resultado'), 2),
                'valor_devengado'            => round($enPeriodo->sum('costo_total_proceso'), 2),
                'procesos'                   => $enPeriodo->values(),
                'rezagados_cantidad'         => $rezagados->count(),
                'rezagados_valor'            => round($rezagados->sum('costo_total_proceso'), 2),
                'rezagados'                  => $rezagados->values(),
            ];
        }

        return response()->json($resultado);
    }

    // GET /api/nomina/liquidaciones?estado=&operario_id=
    public function index(Request $request)
    {
        $liquidaciones = LiquidacionNomina::query()
            ->when($request->query('estado'), fn ($q, $v) => $q->where('estado', $v))
            ->when($request->query('operario_id'), fn ($q, $v) => $q->where('operario_id', $v))
            ->orderByDesc('fecha_fin')
            ->orderByDesc('id')
            ->get();

        return response()->json($liquidaciones);
    }

    // GET /api/nomina/liquidaciones/{id}
    public function show($id)
    {
        $liquidacion = LiquidacionNomina::with([
            'procesos' => fn ($q) => $q->orderBy('fecha_proceso')->orderBy('id'),
        ])->findOrFail($id);

        return response()->json($liquidacion);
    }

    // POST /api/nomina/liquidaciones  (liquida a UN operario)
    public function store(Request $request)
    {
        $data = $request->validate([
            'operario_id'       => 'required|integer',
            'fecha_inicio'      => 'required|date_format:Y-m-d',
            'fecha_fin'         => 'required|date_format:Y-m-d|after_or_equal:fecha_inicio',
            'incluir_rezagados' => 'nullable|boolean',
            'ajuste'            => 'nullable|numeric',
            'concepto_ajuste'   => 'nullable|string|max:255',
            'notas'             => 'nullable|string',
        ]);

        $ajuste = round((float) ($data['ajuste'] ?? 0), 2);

        if ($ajuste != 0 && trim((string) ($data['concepto_ajuste'] ?? '')) === '') {
            return response()->json(['message' => 'Indique el concepto del ajuste'], 422);
        }

        $operario = DB::table('operarios')->where('id', $data['operario_id'])->first();

        if (!$operario) {
            return response()->json(['message' => 'El operario no existe'], 422);
        }

        try {
            $liquidacion = DB::transaction(function () use ($data, $operario, $ajuste) {
                // El servidor recalcula todo: no se confía en los totales del navegador
                $procesos = $this->procesosPendientes(
                    $operario,
                    $data['fecha_inicio'],
                    $data['fecha_fin'],
                    (bool) ($data['incluir_rezagados'] ?? false)
                )->orderBy('fecha_proceso')->orderBy('id')->get();

                if ($procesos->isEmpty()) {
                    abort(422, 'No hay procesos pendientes de liquidar para este operario en el período');
                }

                $devengado = round($procesos->sum('costo_total_proceso'), 2);
                $neto      = round($devengado + $ajuste, 2);

                if ($neto < 0) {
                    abort(422, 'El ajuste no puede dejar el neto a pagar en negativo');
                }

                $liquidacion = LiquidacionNomina::create([
                    'operario_id'          => $operario->id,
                    'operario_identificacion' => $operario->identificacion ?? null,
                    'operario_nombre'      => $this->nombreOperario($operario),
                    'fecha_inicio'         => $data['fecha_inicio'],
                    'fecha_fin'            => $data['fecha_fin'],
                    'total_procesos'       => $procesos->count(),
                    'total_kg_procesados'  => round($procesos->sum('kg_procesar'), 2),
                    'total_kg_resultantes' => round($procesos->sum('kg_resultado'), 2),
                    'valor_devengado'      => $devengado,
                    'ajuste'               => $ajuste,
                    'concepto_ajuste'      => $ajuste != 0 ? trim($data['concepto_ajuste']) : null,
                    'neto_pagar'           => $neto,
                    'estado'               => 'liquidada',
                    'notas'                => $data['notas'] ?? null,
                ]);

                foreach ($procesos as $proceso) {
                    $liquidacion->procesos()->create([
                        'proceso_id'     => $proceso->id,
                        'fecha_proceso'  => $proceso->fecha_proceso,
                        'kg_procesados'  => $proceso->kg_procesar,
                        'kg_resultantes' => $proceso->kg_resultado,
                        'valor'          => $proceso->costo_total_proceso,
                    ]);
                }

                return $liquidacion;
            });
        } catch (QueryException $e) {
            // proceso_id es único: si otra liquidación tomó el mismo proceso al mismo tiempo, se rechaza
            if ((string) $e->getCode() === '23000') {
                return response()->json([
                    'message' => 'Alguno de los procesos ya fue liquidado. Actualice la pantalla e intente de nuevo.',
                ], 409);
            }
            throw $e;
        }

        return response()->json([
            'message' => 'Liquidación registrada correctamente',
            'data'    => $liquidacion->load('procesos'),
        ], 201);
    }

    // POST /api/nomina/liquidaciones/{id}/pagar
    public function pagar(Request $request, $id)
    {
        $liquidacion = LiquidacionNomina::findOrFail($id);

        if ($liquidacion->estado === 'pagada') {
            return response()->json(['message' => 'Esta liquidación ya fue marcada como pagada'], 422);
        }

        $data = $request->validate([
            'fecha_pago' => 'required|date_format:Y-m-d',
            'medio_pago' => 'nullable|string|max:50',
            'notas'      => 'nullable|string',
        ]);

        $liquidacion->update([
            'estado'     => 'pagada',
            'fecha_pago' => $data['fecha_pago'],
            'medio_pago' => $data['medio_pago'] ?? null,
            'notas'      => $data['notas'] ?? $liquidacion->notas,
        ]);

        return response()->json([
            'message' => 'Liquidación marcada como pagada',
            'data'    => $liquidacion->fresh(),
        ]);
    }

    // DELETE /api/nomina/liquidaciones/{id}  (anular: solo si aún no se ha pagado)
    public function destroy($id)
    {
        $liquidacion = LiquidacionNomina::findOrFail($id);

        if ($liquidacion->estado === 'pagada') {
            return response()->json(['message' => 'No se puede anular una liquidación pagada'], 422);
        }

        // Los detalles se borran por cascada y los procesos quedan otra vez pendientes
        $liquidacion->delete();

        return response()->json(['message' => 'Liquidación anulada correctamente']);
    }

    // ------------------------------------------------------------------

    // Procesos de un operario que todavía no pertenecen a ninguna liquidación.
    // En los procesos, identificacion_operario guarda el id del operario; por si alguno
    // quedó guardado con la cédula, también se acepta esa.
    private function baseProcesos(object $operario)
    {
        $claves = array_values(array_unique(array_filter([
            (string) $operario->id,
            (string) ($operario->identificacion ?? ''),
        ], fn ($v) => $v !== '')));

        return Procesos::query()
            ->whereIn('identificacion_operario', $claves)
            ->whereNotIn('id', DB::table('liquidacion_nomina_procesos')->select('proceso_id'));
    }

    // Pendientes hasta la fecha final; con $incluirRezagados se suman también los anteriores al inicio
    private function procesosPendientes(object $operario, string $inicio, string $fin, bool $incluirRezagados)
    {
        $q = $this->baseProcesos($operario)->whereDate('fecha_proceso', '<=', $fin);

        if (!$incluirRezagados) {
            $q->whereDate('fecha_proceso', '>=', $inicio);
        }

        return $q;
    }

    private function nombreOperario(object $operario): string
    {
        return trim(($operario->nombre ?? '') . ' ' . ($operario->apellidos ?? ''));
    }
}
