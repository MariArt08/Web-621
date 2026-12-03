<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Secciones\StoreSeccionRequest;
use App\Http\Requests\Secciones\UpdateSeccionRequest;
use App\Models\Seccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeccionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Seccion::with(['lote.finca', 'areas']);

        if ($request->has('condicion')) {
            $condicion = $request->input('condicion');
            $campo = 'area_' . $condicion;

            $query->whereHas('areas', function ($q) use ($campo) {
                $q->where($campo, '>', 0);
            });
        }

        $secciones = $query->paginate(15);

        return response()->json($secciones);
    }

    public function store(StoreSeccionRequest $request): JsonResponse
    {
        $seccion = Seccion::create($request->validated());

        $seccion->areas()->create([
            'area_sin_preparar' => 0,
            'area_preparada' => 0,
            'area_sembrada' => 0,
            'area_disponible' => 0,
        ]);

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
