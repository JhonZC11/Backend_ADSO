<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    //GET
    public function index(){
        return response()->json(Producto::all());
    }

    public function show(int $id)
    {
        $producto = Producto::findOrFail($id);

        $stockActual = $producto->stock_actual;

        return response()->json([
            'stock_actual' => $stockActual,
        ]);
    }
    


    // POST /api/productos
    public function store(Request $request){
        $request->validate([
            'codigo' => 'required|string|unique:productos,codigo',
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|integer',
            'unidad_medida' => 'required|string',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'stock_maximo' => 'required|integer|min:0',
            'precio_unitario' => 'required|numeric|min:0',
            'ubicacion' => 'nullable|string',
            'activo' => 'required|boolean',
        ]);

        $producto = Producto::create($request->all());

        return response()->json($producto, 201);
    }

    // PUT /api/productos/{id}
    public function update(Request $request, $id){
        $producto = Producto::findOrFail($id);

        $request->validate([
            'codigo' => 'required|string|unique:productos,codigo,' . $id,
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|integer',
            'unidad_medida' => 'required|string',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'stock_maximo' => 'required|integer|min:0',
            'precio_unitario' => 'required|numeric|min:0',
            'ubicacion' => 'nullable|string',
            'activo' => 'required|boolean',
        ]);

        $producto->update($request->all());

        return response()->json($producto);
    }

    // DELETE /api/productos/{id}
    public function destroy($id){
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return response()->json(null, 204);
    }

}
