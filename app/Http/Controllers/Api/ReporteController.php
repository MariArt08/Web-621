<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    private const TTL = 60; 

    private function ha($valor): float
    {
        return round((float) $valor, 2);
    }

    private function sumasAreas(): string
    {
        return "COALESCE(SUM(sa.area_sembrada), 0) as sembrada,
                COALESCE(SUM(sa.area_preparada), 0) as preparada,
                COALESCE(SUM(sa.area_sin_preparar), 0) as sin_preparar,
                COALESCE(SUM(sa.area_disponible), 0) as disponible";
    }

    private function formatearAreas(object $r): array
    {
        return [
            'sembrada'     => $this->ha($r->sembrada),
            'preparada'    => $this->ha($r->preparada),
            'sin_preparar' => $this->ha($r->sin_preparar),
            'disponible'   => $this->ha($r->disponible),
        ];
    }


    private function baseAreas()
    {
        return DB::table('seccion_areas as sa')
            ->join('secciones as s', 's.id', '=', 'sa.seccion_id')
            ->join('lotes as l', 'l.id', '=', 's.lote_id')
            ->join('fincas as f', 'f.id', '=', 'l.finca_id')
            ->whereNull('s.deleted_at')
            ->whereNull('l.deleted_at')
            ->whereNull('f.deleted_at');
    }

    private function noEncontrado(string $entidad): JsonResponse
    {
        return response()->json(['message' => "$entidad no encontrada."], 404);
    }
}