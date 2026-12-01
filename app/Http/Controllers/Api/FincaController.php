<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Fincas\StoreFincaRequest;
use App\Http\Requests\Fincas\UpdateFincaRequest;
use App\Models\Finca;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FincaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Finca::query();

        if ($request->filled('estado')) {
            $query->where('estado', filter_var($request->input('estado'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('nombre', 'ilike', "%{$s}%")
                  ->orWhere('codigo', 'ilike', "%{$s}%");
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return response()->json($query->orderBy('nombre')->paginate($perPage));
    }

    public function store(StoreFincaRequest $request): JsonResponse
    {
        $finca = Finca::create($request->validated());

        return response()->json([
            'message' => 'Finca registrada correctamente.',
            'data' => $finca,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $finca = Finca::withCount('lotes')->findOrFail($id);

        return response()->json(['data' => $finca]);
    }

    public function update(UpdateFincaRequest $request, int $id): JsonResponse
    {
        $finca = Finca::findOrFail($id);
        $finca->update($request->validated());

        return response()->json([
            'message' => 'Finca actualizada correctamente.',
            'data' => $finca->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $finca = Finca::findOrFail($id);
        $finca->delete();

        return response()->json(['message' => 'Finca eliminada correctamente.']);
    }
}
