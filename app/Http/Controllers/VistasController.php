<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vistas;


class VistasController extends Controller
{
    public function index(Request $request)
    {
        $query = Vistas::query();

        if ($search = $request->get('search')) {
            $query->where('nombre', 'like', "%{$search}%");
        }
        if ($sortBy = $request->get('sortBy')) {
            $sortOrder = $request->get('sortOrder', 'asc');
            $query->orderBy($sortBy, $sortOrder);
        }
        if($request->header('idEmpresa') && $request->header('idEmpresa') != null){
            $query->where('empresa_id', $request->header('idEmpresa'));
        }

        return $query->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'condicion' => 'required|string',
        ]);
        $data['empresa_id'] = $request->header('idEmpresa');
        $line = Vistas::create($data);
        return response()->json($data, 201);
    }

    public function show($id)
    {
        return Vistas::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $line = Vistas::findOrFail($id);
        $data = $request->validate([
            'nombre' => 'required|string',
            'condicion' => 'required|string',
        ]);
        $data['empresa_id'] = $request->header('idEmpresa');
        $line->update($data);
        return response()->json($line);
    }

    public function destroy($id)
    {
        $line = Vistas::findOrFail($id);
        $line->delete();
        return response()->json(null, 204);
    }
}
