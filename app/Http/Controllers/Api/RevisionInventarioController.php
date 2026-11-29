<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\RevisionInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevisionInventarioController extends Controller
{
    // GET /api/revisiones-inventario
    public function index()
    {
        $revisiones = RevisionInventario::with('items')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($r) => $this->formatear($r));

        return response()->json($revisiones);
    }

    // POST /api/revisiones-inventario
    public function store(Request $request)
    {
        $data = $request->validate([
            'mes'                => 'required|integer|between:1,12',
            'anio'               => 'required|integer|min:2000|max:2100',
            'fecha'              => 'required|date',

            'items'              => 'required|array|min:1',
            'items.*.productoId' => 'required|integer|exists:productos,id',
            'items.*.fisico'     => 'required|numeric|min:0',
            'items.*.sistema'    => 'required|numeric|min:0',
        ]);

        $revision = DB::transaction(function () use ($data) {
            $revision = RevisionInventario::create([
                'mes'   => $data['mes'],
                'anio'  => $data['anio'],
                'fecha' => $data['fecha'],
            ]);

            // Código, nombre y unidad se leen de la BD (no del navegador)
            $productos = Producto::whereIn('id', collect($data['items'])->pluck('productoId'))
                ->get()
                ->keyBy('id');

            foreach ($data['items'] as $item) {
                $p       = $productos[$item['productoId']];
                $fisico  = (float) $item['fisico'];
                $sistema = (float) $item['sistema'];

                $revision->items()->create([
                    'producto_id' => $p->id,
                    'codigo'      => $p->codigo,
                    'nombre'      => $p->nombre,
                    'unidad'      => $p->unidad_medida,
                    'fisico'      => $fisico,
                    'sistema'     => $sistema,
                    'diferencia'  => round($fisico - $sistema, 2), // se recalcula aquí
                ]);
            }

            return $revision->load('items');
        });

        return response()->json([
            'message' => 'Revisión guardada correctamente',
            'data'    => $this->formatear($revision),
        ], 201);
    }

    // Misma forma que la interfaz Revision del frontend
    private function formatear(RevisionInventario $r): array
    {
        return [
            'id'    => (string) $r->id,
            'mes'   => $r->mes,
            'anio'  => $r->anio,
            'fecha' => $r->fecha->format('Y-m-d'),
            'items' => $r->items->map(fn ($i) => [
                'productoId' => (string) $i->producto_id,
                'codigo'     => $i->codigo,
                'nombre'     => $i->nombre,
                'unidad'     => $i->unidad,
                'fisico'     => $i->fisico,
                'sistema'    => $i->sistema,
                'diferencia' => $i->diferencia,
            ])->values(),
        ];
    }
}
