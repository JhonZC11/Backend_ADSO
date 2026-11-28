<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // GET /api/clientes
    public function index()
    {
        return response()->json(
            Cliente::all()
        );
    }

    // POST /api/clientes
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'identificacion' => 'required|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|string',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
        ]);

        $cliente = Cliente::create($request->all());

        return response()->json($cliente, 201);
    }

    // PUT /api/clientes/{id}
    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'identificacion' => 'required|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|string',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
        ]);

        $cliente->update($request->all());

        return response()->json($cliente);
    }

    // DELETE /api/clientes/{id}
    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return response()->json($cliente);
    }
}