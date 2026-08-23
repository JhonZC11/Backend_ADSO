<?php
// app/Http/Controllers/Api/UsuarioController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User as Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // GET /api/usuarios
    public function index()
    {
        return response()->json(
            Usuario::all()
        );
    }

    // POST /api/usuarios
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario = Usuario::create($request->all());

        return response()->json($usuario, 201);
    }

    // PUT /api/usuarios/{id}
    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario->update($request->all());

        return response()->json($usuario);
    }

    // DELETE /api/usuarios/{id}
    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();
        return response()->json($usuario);
    }
}