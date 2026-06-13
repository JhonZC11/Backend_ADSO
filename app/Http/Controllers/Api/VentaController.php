<?php

namespace App\Http\Controllers\Api;

use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VentaController extends Controller
{
    //GET
    public function index() {
        return response()->json(
            Venta::orderBy('id', 'desc')->get()
        );
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'numero_venta'    => 'required|string|unique:ventas,numero_venta',
        'cliente'         => 'required|string|max:255',
        'fecha'           => 'required|date',
        'notas'           => 'nullable|string',
        'producto_codigo' => 'required|string',
        'cantidad'        => 'required|numeric|min:1',
        'precio_unitario' => 'required|numeric|min:0',
        'descuento'       => 'required|numeric|min:0',
        'total'           => 'required|numeric|min:0',
    ]);

    try {
        $venta = Venta::create($validated);
        /*dd([
            'origen'            => $productoId,
            'kg_a_mover'        => $validated['cantidad'],
        ]);*/
        //$productoId  = Producto::find("5");
        $productoId = Producto::where('codigo', $validated['producto_codigo'])->first();
        $productoId->stock_actual  -= $validated['cantidad']*10;
        $productoId->save();      


        return response()->json([
            'message' => 'Venta creada exitosamente',
            'data'    => $venta,
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al crear la venta',
            'error'   => $e->getMessage(),
        ], 500);
    }
}
}   