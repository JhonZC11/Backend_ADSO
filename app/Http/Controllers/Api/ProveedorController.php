<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proveedores;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    //GET
    public function index(){
        return response()->json(
            Proveedores::orderBy('id', 'desc')->get()
        );
    }

    //POST
    public function store(Request $request){
        $data = $request->validate([
            'nit' => 'required|string|max:50|unique:proveedores,nit',
            'nombre' => 'required|string|max:255',
            'c_item' => 'nullable|string|max:255',
        ]);

        $proveedor = Proveedores::create($data);

        return response()->json($proveedor, 201);
    }

    //GET
    public function show($id){
        return response()->json(
            Proveedores::findOrFail($id)
        );
    }

    //PUT
    public function update(Request $request, $id){
        $proveedor = Proveedores::findOrFail($id);

        $data = $request->validate([
            'nit' => 'required|string|max:50|unique:proveedores,nit,' . $proveedor->id,
            'nombre' => 'required|string|max:255',
        ]);

        $proveedor->update($data);

        return response()->json($proveedor);
    }

    //DELETE
    public function destroy($id){
        Proveedores::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Proveedor eliminado correctamente'
        ]);
    }
}
