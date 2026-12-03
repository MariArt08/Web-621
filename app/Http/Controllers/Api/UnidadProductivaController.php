<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Unidades\StoreUnidadRequest;
use App\Models\UnidadProductiva;
use Illuminate\Http\JsonResponse;

class UnidadProductivaController extends Controller
{
    public function store(StoreUnidadRequest $request): JsonResponse
    {
        $unidad = UnidadProductiva::create($request->validated());

        return response()->json([
            'message' => 'Unidad productiva creada correctamente.',
            'data' => $unidad,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $unidad = UnidadProductiva::with(['seccion', 'etapaActual.etapa'])->findOrFail($id);

        return response()->json(['data' => $unidad]);
    }
}
