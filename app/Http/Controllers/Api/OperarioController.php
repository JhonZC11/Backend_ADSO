<?php
// app/Http/Controllers/Api/OperarioController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Operario;
use Illuminate\Http\Request;

class OperarioController extends Controller
{
    // GET /api/operarios
    public function index()
    {
        return response()->json(
            Operario::all()
        );
    }

    // POST /api/operarios
    public function store(Request $request)
    {
        $request->validate([
            'identificacion' => 'required|numeric|unique:operarios,identificacion',
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'edad' => 'required|integer|min:18|max:60',
        ]);

        $operario = Operario::create($request->all());

        return response()->json($operario, 201);
    }

    // PUT /api/operarios/{id}
    public function update(Request $request, $id)
    {
        $operario = Operario::findOrFail($id);

        $request->validate([
            'identificacion' => 'required|numeric|unique:operarios,identificacion,' . $id,
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'edad' => 'required|integer|min:18|max:60',
        ]);

        $operario->update($request->all());

        return response()->json($operario);
    }

    // DELETE /api/operarios/{id}
    public function destroy($id)
    {
        $operario = Operario::findOrFail($id);
        $operario->delete();
        return response()->json($operario);
    }
}
