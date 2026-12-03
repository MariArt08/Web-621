<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Secciones\StoreSeccionRequest;
use App\Http\Requests\Secciones\UpdateSeccionRequest;
use App\Models\Seccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeccionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Seccion::with(['lote.finca', 'areas']);

        if ($request->filled('condicion')) {
            $permitidas = ['sembrada', 'preparada', 'sin_preparar', 'disponible'];

            if (!in_array($request->condicion, $permitidas, true)) {
                return response()->json([
                    'message' => 'Condición inválida. Valores permitidos: ' . implode(', ', $permitidas),
                ], 422);
            }

            $campo = 'area_' . $request->condicion;
            $query->whereHas('areas', fn ($q) => $q->where($campo, '>', 0));
        }

        return response()->json($query->paginate(15));
    }

    public function store(StoreSeccionRequest $request): JsonResponse
    {
        $seccion = DB::transaction(function () use ($request) {
            $seccion = Seccion::create($request->validated());

            $seccion->areas()->create([
                'area_sin_preparar' => 0,
                'area_preparada' => 0,
                'area_sembrada' => 0,
                'area_disponible' => 0,
            ]);

            return $seccion;
        });

        return response()->json($seccion->load('areas'), 201);
    }

    public function show(Seccion $seccion): JsonResponse
    {
        return response()->json($seccion->load(['lote.finca', 'areas']));
    }

    public function update(UpdateSeccionRequest $request, Seccion $seccion): JsonResponse
    {
        $seccion->update($request->validated());

        return response()->json($seccion->load('areas'));
    }

    public function destroy(Seccion $seccion): JsonResponse
    {
        $seccion->delete();

        return response()->json(['message' => 'Sección eliminada correctamente.']);
    }
}
