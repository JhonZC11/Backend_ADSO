<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movimientos;
use App\Models\Producto;



class MovimientoController extends Controller
{
    //GET
    public function index(){
        return response()->json(
            Movimientos::orderBy('id', 'desc')->get()
        );
    }

    //POST
    public function store(Request $request){

        $data = $request->validate([
            'motivo'           => 'required|string|max:255',
            'documento'        => 'nullable|string|max:100',
            'fecha_actual'     => 'required|date',
    
            'proveedor'        => 'nullable|integer',
            'nombre_proveedor' => 'nullable|string|max:255',
    
            'fecha_factura'    => 'nullable|date',
    
            'productoId'          => 'string',
            'descripcion_item' => 'nullable|string',
    
            'cantidad'      => 'required|numeric|min:0',
            'valor_unitario'   => 'required|numeric|min:0',
    
            'tipo' => 'required|string|in:entrada,salida',

            'notas'            => 'nullable|string',

            'stockAnterior' => 'nullable|numeric|min:0',
            'stockNuevo' => 'nullable|numeric|min:0',
        ]);
        
 $producto = Producto::where('codigo', $data['productoId'])->first();

if (!$producto) {
    return response()->json(['message' => 'El producto no existe'], 422);
}

$stockActual = $producto->stock_actual ?? 0;

// Cálculo automático del total y del stock
$data['valor_total']   = $data['cantidad'] * $data['valor_unitario'];
$data['stockAnterior'] = $stockActual;
$data['stockNuevo']    = $data['tipo'] === 'entrada'
    ? $stockActual + $data['cantidad']
    : $stockActual - $data['cantidad'];

$producto->stock_actual = $data['stockNuevo'];
$producto->save();
        
/*
        // Verificar si el producto existe
        if ($producto) {
            // Actualizar el campo stock en el modelo
            $producto->stock_actual = $stockNuevo;
            
            // Guardar los cambios en la base de datos
            $producto->stock_actual = $stockNuevo;
            
        }

*/

        // Crear movimiento
        $movimiento = Movimientos::create($data);
    
        return response()->json([
            'message' => 'Movimiento creado correctamente',
            'data'    => $movimiento
        ], 201);
    }
    
    //GET/id
    public function show($id){
        $movimiento = Movimientos::findOrFail($id);

        return response()->json($movimiento);
    }

    //PUT/id
    public function update(Request $request, $id){
        $movimiento = Movimientos::findOrFail($id);

        $data = $request->validate([
            'motivo'           => 'required|string|max:255',
            'n_factura'        => 'nullable|string|max:100',
            'fecha_actual'     => 'required|date',

            'proveedor'        => 'nullable|integer',
            'nombre_proveedor' => 'nullable|string|max:255',

            'fecha_factura'    => 'nullable|date',

            'id_item'          => 'nullable|integer',
            'descripcion_item' => 'nullable|string',

            'cantidad_kg'      => 'required|numeric|min:0',
            'valor_unitario'   => 'required|numeric|min:0',

            'notas'            => 'nullable|string',
        ]);

        // Recalcular total
        $data['valor_total'] = $data['cantidad_kg'] * $data['valor_unitario'];

        $movimiento->update($data);

        return response()->json([
            'message' => 'Movimiento actualizado correctamente',
            'data'    => $movimiento
        ]);
    }

    //DELETE/id
    public function destroy($id){
        $movimiento = Movimientos::findOrFail($id);
        $movimiento->delete();

        return response()->json([
            'message' => 'Movimiento eliminado correctamente'
        ]);
    }



}
