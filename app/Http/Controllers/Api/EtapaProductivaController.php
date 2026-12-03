<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Etapas\StoreEtapaRequest;
use App\Http\Requests\Etapas\UpdateEtapaRequest;
use App\Models\EtapaProductiva;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EtapaProductivaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = EtapaProductiva::query();

        if ($request->filled('estado')) {
            $query->where('estado', filter_var($request->input('estado'), FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return response()->json($query->orderBy('orden')->paginate($perPage));
    }

    public function store(StoreEtapaRequest $request): JsonResponse
    {
        $etapa = EtapaProductiva::create($request->validated());

        return response()->json([
            'message' => 'Etapa productiva creada correctamente.',
            'data' => $etapa,
        ], 201);
    }

    public function update(UpdateEtapaRequest $request, int $id): JsonResponse
    {
        $etapa = EtapaProductiva::findOrFail($id);
        $etapa->update($request->validated());

        return response()->json([
            'message' => 'Etapa productiva actualizada correctamente.',
            'data' => $etapa->fresh(),
        ]);
    }
}
