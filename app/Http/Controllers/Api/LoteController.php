<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lotes\StoreLoteRequest;
use App\Http\Requests\Lotes\UpdateLoteRequest;
use App\Models\Finca;
use App\Models\Lote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LoteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Lote::query()->with('finca:id,nombre,codigo');

        if ($request->filled('finca_id')) {
            $query->where('finca_id', $request->integer('finca_id'));
        }

        if ($request->filled('estado')) {
            $query->where('estado', filter_var($request->input('estado'), FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return response()->json($query->orderBy('codigo')->paginate($perPage));
    }

    public function porFinca(Request $request, int $id): JsonResponse
    {
        $finca = Finca::findOrFail($id);
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return response()->json($finca->lotes()->orderBy('codigo')->paginate($perPage));
    }

    public function storePorFinca(StoreLoteRequest $request, int $id): JsonResponse
    {
        $finca = Finca::findOrFail($id);

        $lote = $finca->lotes()->create($request->validated());

        return response()->json([
            'message' => 'Lote creado correctamente.',
            'data' => $lote,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $lote = Lote::with('finca:id,nombre,codigo')->findOrFail($id);

        return response()->json(['data' => $lote]);
    }

    public function update(UpdateLoteRequest $request, int $id): JsonResponse
    {
        $lote = Lote::findOrFail($id);
        $lote->update($request->validated());

        return response()->json([
            'message' => 'Lote actualizado correctamente.',
            'data' => $lote->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $lote = Lote::findOrFail($id);
        $lote->delete();

        return response()->json(['message' => 'Lote eliminado correctamente.']);
    }

    public function secciones(int $id): JsonResponse
    {
        $lote = Lote::findOrFail($id);

        // Hasta que el Integrante 3 cree la tabla, devuelve lista vacía.
        $secciones = Schema::hasTable('secciones')
            ? DB::table('secciones')
                ->where('lote_id', $lote->id)
                ->whereNull('deleted_at')
                ->orderBy('codigo')
                ->get()
            : collect();

        return response()->json(['data' => $secciones]);
    }
}
