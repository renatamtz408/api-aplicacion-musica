<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlatilloController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Platillo::with('categoria')->latest();

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->integer('categoria_id'));
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'precio' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
        ]);

        $platillo = Platillo::create($validated);
        $platillo->load('categoria');

        return response()->json([
            'message' => 'Platillo creado correctamente',
            'data' => $platillo,
        ], 201);
    }

    public function show(int $id): JsonResponse
{
    $platillo = Platillo::with('categoria')->find($id);

    if (!$platillo) {
        return response()->json([
            'message' => 'Platillo no encontrado',
        ], 404);
    }

    return response()->json([
        'data' => $platillo,
    ]);
}

    public function update(Request $request, int $id): JsonResponse
    {
        $platillo = Platillo::findOrFail($id);
        $validated = $request->validate([
            'categoria_id' => ['sometimes', 'required', 'integer', 'exists:categorias,id'],
            'nombre' => ['sometimes', 'required', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0.01', 'max:999999.99'],
        ]);

        $platillo->update($validated);
        $platillo->load('categoria');

        return response()->json([
            'message' => 'Platillo actualizado correctamente',
            'data' => $platillo,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $platillo = Platillo::findOrFail($id);
        $platillo->delete();

        return response()->json([
            'message' => 'Platillo eliminado correctamente',
        ]);
    }
}
