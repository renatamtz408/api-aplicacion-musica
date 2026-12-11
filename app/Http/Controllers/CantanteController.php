<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;

class CantanteController extends Controller
{
    public function index()
    {
        $cantantes = Cantante::with('canciones')->get();

        return response()->json($cantantes);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_artistico' => 'required|string|unique:cantantes,nombre_artistico',
            'fecha_nacimiento' => 'required|date',
            'activo' => 'sometimes|boolean',
        ]);

        $cantante = Cantante::create($datos);

        return response()->json([
            'mensaje' => 'Cantante creado correctamente',
            'data' => $cantante->load('canciones'),
        ], 201);
    }

    public function show($id)
    {
        $cantante = Cantante::with('canciones')->find($id);

        if (! $cantante) {
            return response()->json(['mensaje' => 'Cantante no encontrado'], 404);
        }

        return response()->json($cantante);
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return response()->json(['mensaje' => 'Cantante no encontrado'], 404);
        }

        $datos = $request->validate([
            'nombre_artistico' => 'sometimes|required|string|unique:cantantes,nombre_artistico,' . $cantante->id,
            'fecha_nacimiento' => 'sometimes|required|date',
            'activo' => 'sometimes|boolean',
        ]);

        $cantante->update($datos);

        return response()->json([
            'mensaje' => 'Cantante actualizado correctamente',
            'data' => $cantante->load('canciones'),
        ]);
    }

    public function destroy($id)
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return response()->json(['mensaje' => 'Cantante no encontrado'], 404);
        }

        $cantante->delete();

        return response()->json([
            'mensaje' => 'Cantante eliminado correctamente',
        ]);
    }
}
