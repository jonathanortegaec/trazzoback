<?php
namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function index()
    {
        return Configuracion::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'tipo' => 'required|string',
            'valor' => 'required|string',
        ]);
        $config = Configuracion::create($data);
        return response()->json($config, 201);
    }

    public function show($id)
    {
        return Configuracion::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $config = Configuracion::findOrFail($id);
        $data = $request->validate([
            'nombre' => 'string',
            'tipo' => 'string',
            'valor' => 'string',
        ]);
        $config->update($data);
        return response()->json($config);
    }

    public function destroy($id)
    {
        $config = Configuracion::findOrFail($id);
        $config->delete();
        return response()->json(null, 204);
    }
}
