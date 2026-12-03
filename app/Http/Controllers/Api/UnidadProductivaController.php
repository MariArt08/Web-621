<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Unidades\CambiarEtapaRequest;
use App\Http\Requests\Unidades\StoreUnidadRequest;
use App\Models\HistorialEtapa;
use App\Models\UnidadProductiva;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    public function cambiarEtapa(CambiarEtapaRequest $request, int $id): JsonResponse
    {
        $unidad = UnidadProductiva::findOrFail($id);

        if ((float) $unidad->area_sembrada <= 0) {
            return response()->json([
                'message' => 'No se puede asignar una etapa a una unidad sin área sembrada.',
            ], 422);
        }

        $etapaId = $request->integer('etapa_id');

        $nuevo = DB::transaction(function () use ($unidad, $etapaId, $request) {
            $actual = HistorialEtapa::where('unidad_productiva_id', $unidad->id)
                ->whereNull('fecha_fin')
                ->lockForUpdate()
                ->first();

            if ($actual && $actual->etapa_id === $etapaId) {
                throw ValidationException::withMessages([
                    'etapa_id' => 'La unidad ya se encuentra en esa etapa.',
                ]);
            }

            if ($actual) {
                $actual->update([
                    'fecha_fin' => now()->toDateString(),
                    'estado' => 'completada',
                ]);
            }

            return HistorialEtapa::create([
                'unidad_productiva_id' => $unidad->id,
                'etapa_id' => $etapaId,
                'fecha_inicio' => now()->toDateString(),
                'observaciones' => $request->input('observaciones'),
                'estado' => 'en_curso',
            ]);
        });

        return response()->json([
            'message' => 'Etapa actualizada correctamente.',
            'data' => $nuevo->load('etapa'),
        ]);
    }

    public function historial(int $id): JsonResponse
    {
        $unidad = UnidadProductiva::findOrFail($id);

        $historial = HistorialEtapa::with('etapa')
            ->where('unidad_productiva_id', $unidad->id)
            ->orderBy('fecha_inicio')
            ->orderBy('id')
            ->get();

        return response()->json(['data' => $historial]);
    }

    public function etapaActual(int $id): JsonResponse
    {
        $unidad = UnidadProductiva::findOrFail($id);

        $actual = HistorialEtapa::with('etapa')
            ->where('unidad_productiva_id', $unidad->id)
            ->whereNull('fecha_fin')
            ->first();

        if (!$actual) {
            return response()->json([
                'message' => 'La unidad no tiene una etapa activa.',
            ], 404);
        }

        return response()->json(['data' => $actual]);
    }
}
