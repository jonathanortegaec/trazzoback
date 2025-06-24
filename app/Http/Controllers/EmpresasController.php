<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresas;

class EmpresasController extends Controller
{
    public function dashboard(Request $request)
    {
        $empresas = Empresas::select('id','estado')->get();
        $todos = $empresas->count();
        $activos = $empresas->where('estado','A')->count();
        $inactivos = $empresas->where('estado','I')->count();
        return response()->json(compact('todos','activos','inactivos'));
    }
    public function index(Request $request)
    {
        $query = Empresas::query();

        if ($search = $request->get('search')) {
            $query->where('nombre', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('ruc', 'like', "%{$search}%");
        }
        if ($sortBy = $request->get('sortBy')) {
            $sortOrder = $request->get('sortOrder', 'asc');
            $query->orderBy($sortBy, $sortOrder);
        }

        return $query->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'ruc' => 'required|string',
            'email' => 'required|string',
        ]);
        $line = Empresas::create($request->all());
        return response()->json($line, 201);
    }

    public function show($id)
    {
        return Empresas::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $line = Empresas::findOrFail($id);
        $data = $request->validate([
            'nombre' => 'required|string',
            'ruc' => 'required|string',
            'email' => 'required|string',
        ]);
        $line->update($request->all());
        return response()->json($line);
    }

    public function destroy($id)
    {
        $line = Empresas::findOrFail($id);
        $line->delete();
        return response()->json(null, 204);
    }
}
