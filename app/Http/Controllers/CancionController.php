<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use Illuminate\Http\Request;

class CancionController extends Controller
{
    public function index()
    {
        $canciones = Cancion::with('cantante')->get();

        return response()->json($canciones);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|unique:canciones,nombre',
            'cantante_id' => 'required|exists:cantantes,id',
            'duracion' => 'required|integer|min:1',
            'activo' => 'sometimes|boolean',
        ]);

        $cancion = Cancion::create($datos);

        return response()->json([
            'mensaje' => 'Canción creada correctamente',
            'data' => $cancion->load('cantante'),
        ], 201);
    }

    public function show($id)
    {
        $cancion = Cancion::with('cantante')->find($id);

        if (! $cancion) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        return response()->json($cancion);
    }

    public function update(Request $request, $id)
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|unique:canciones,nombre,' . $cancion->id,
            'cantante_id' => 'sometimes|required|exists:cantantes,id',
            'duracion' => 'sometimes|required|integer|min:1',
            'activo' => 'sometimes|boolean',
        ]);

        $cancion->update($datos);

        return response()->json([
            'mensaje' => 'Canción actualizada correctamente',
            'data' => $cancion->load('cantante'),
        ]);
    }

    public function destroy($id)
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        $cancion->delete();

        return response()->json([
            'mensaje' => 'Canción eliminada correctamente',
        ]);
    }

    public function obtenerDuracion($direccion)
    {
        $orden = strtolower($direccion);

        if (! in_array($orden, ['asc', 'desc'])) {
            return response()->json([
                'mensaje' => 'Especifique el orden asc o desc.',
            ], 400);
        }

        $canciones = Cancion::with('cantante')
            ->orderBy('duracion', $orden)
            ->get();

        return response()->json($canciones);
    }
}
