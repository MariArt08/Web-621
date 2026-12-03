<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Secciones\UpdateAreasRequest;
use App\Models\Seccion;
use Illuminate\Http\JsonResponse;

class AreaController extends Controller
{
    public function show(Seccion $seccion): JsonResponse
    {
        $areas = $seccion->areas;

        if (!$areas) {
            return response()->json(['message' => 'Esta sección no tiene distribución de áreas.'], 404);
        }

        return response()->json($areas);
    }

    public function update(UpdateAreasRequest $request, Seccion $seccion): JsonResponse
    {
        $areas = $seccion->areas;

        if (!$areas) {
            return response()->json(['message' => 'Esta sección no tiene distribución de áreas.'], 404);
        }

        $areas->update($request->validated());

        return response()->json([
            'message' => 'Distribución de áreas actualizada correctamente.',
            'data' => $areas,
        ]);
    }
}
