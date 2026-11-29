<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Procesos;
use App\Models\Producto;

use Illuminate\Http\Request;

class ProcesoController extends Controller
{
    //GET
    public function index() {

        return response()->json(
            Procesos::orderBy('id', 'desc')->get()
        );
    }

    //POST
    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha_proceso'           => 'required|date',
            'identificacion_operario' => 'required|numeric',
            'producto_procesar'       => 'required|numeric',
            'producto_procesado'      => 'required|numeric',
            'kg_procesar'             => 'required|numeric|min:0.01',
            'costo_kg'                => 'required|numeric|min:0',
            'porcentaje_merma'        => 'nullable|numeric|min:0|max:100',
            'notas'                   => 'nullable|string',
        ]);
    
        // 🔒 Backend calcula
        $porcentajeMerma = $data['porcentaje_merma'] ?? 0;
        $kgResultado     = $data['kg_procesar'] * (1 - ($porcentajeMerma / 100));
        $costoTotal      = $kgResultado * $data['costo_kg'];
    
        $data['kg_resultado']        = round($kgResultado, 2);
        $data['costo_total_proceso'] = round($costoTotal, 2);
        $data['porcentaje_merma']    = $porcentajeMerma;
    
        $proceso = Procesos::create($data);
    
        // ✅ Actualizar inventario justo después de crear el proceso
        $productoOrigen  = Producto::find($data['producto_procesar']);
        $productoDestino = Producto::find($data['producto_procesado']);


        if($data['producto_procesar'] == 4){
            $bolsa = Producto::find(10);
            $bolsa->stock_actual = $bolsa->stock_actual - 1;
            $bolsa->save();
        }

        if($data['producto_procesar'] == 1){
            $quimico = Producto::find(7);
            $valorQuimico = $data['kg_procesar'] * 0.015;
            $quimico->stock_actual = $quimico->stock_actual - $valorQuimico;
            $quimico->save();
        }
    
        /* DEBUG - verificar antes de operar (quitar cuando funcione)
        dd([
            'origen'            => $productoOrigen,
            'destino'           => $productoDestino,
            'kg_a_mover'        => $data['kg_procesar'],
            'kg_resultado'      => $data['kg_resultado'],
        ]);*/
    
        $productoOrigen->stock_actual  -= $data['kg_procesar'];
        $productoDestino->stock_actual += $data['kg_resultado'];
    
        $productoOrigen->save();
        $productoDestino->save();
    
        return response()->json([
            'message' => 'Proceso registrado correctamente',
            'data'    => $proceso
        ], 201);
    }


    //GET/id
    public function show($id){

        $proceso = Procesos::findOrFail($id);
    
        return response()->json($proceso);
    }
    


}
