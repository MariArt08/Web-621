<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Etapas\StoreEtapaRequest;
use App\Http\Requests\Etapas\UpdateEtapaRequest;
use App\Models\EtapaProductiva;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        public function secciones(int $id): JsonResponse
    {
        $etapa = DB::table('etapas_productivas')->where('id', $id)->first();

        if (!$etapa) {
            return response()->json(['message' => 'Etapa no encontrada.'], 404);
        }

        $secciones = DB::table('historial_etapas as h')
            ->join('unidades_productivas as u', 'u.id', '=', 'h.unidad_productiva_id')
            ->join('secciones as s', 's.id', '=', 'u.seccion_id')
            ->where('h.etapa_id', $id)
            ->whereNull('h.fecha_fin')
            ->whereNull('u.deleted_at')
            ->whereNull('s.deleted_at')
            ->groupBy('s.id', 's.lote_id', 's.codigo', 's.nombre')
            ->select(
                's.id',
                's.lote_id',
                's.codigo',
                's.nombre',
                DB::raw('COUNT(u.id) as unidades'),
                DB::raw('ROUND(SUM(u.area_sembrada), 2) as area_sembrada')
            )
            ->get();

        return response()->json([
            'etapa' => ['id' => $etapa->id, 'nombre' => $etapa->nombre],
            'data' => $secciones,
        ]);
    }
}
