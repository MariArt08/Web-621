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



    public function resumenFinca(int $id): JsonResponse
    {
        $finca = DB::table('fincas')->where('id', $id)->whereNull('deleted_at')->first();
        if (!$finca) {
            return $this->noEncontrado('Finca');
        }

        $data = Cache::remember("reportes:finca:$id:resumen", self::TTL, function () use ($finca, $id) {
            $conteos = DB::table('lotes as l')
                ->leftJoin('secciones as s', function ($j) {
                    $j->on('s.lote_id', '=', 'l.id')->whereNull('s.deleted_at');
                })
                ->leftJoin('unidades_productivas as u', function ($j) {
                    $j->on('u.seccion_id', '=', 's.id')->whereNull('u.deleted_at');
                })
                ->where('l.finca_id', $id)
                ->whereNull('l.deleted_at')
                ->selectRaw('COUNT(DISTINCT l.id) as lotes,
                             COUNT(DISTINCT s.id) as secciones,
                             COUNT(DISTINCT u.id) as unidades')
                ->first();

            $areas = $this->baseAreas()
                ->where('f.id', $id)
                ->selectRaw($this->sumasAreas())
                ->first();

            $porEtapa = DB::table('historial_etapas as h')
                ->join('etapas_productivas as e', 'e.id', '=', 'h.etapa_id')
                ->join('unidades_productivas as u', 'u.id', '=', 'h.unidad_productiva_id')
                ->join('secciones as s', 's.id', '=', 'u.seccion_id')
                ->join('lotes as l', 'l.id', '=', 's.lote_id')
                ->whereNull('h.fecha_fin')
                ->whereNull('u.deleted_at')
                ->whereNull('s.deleted_at')
                ->where('l.finca_id', $id)
                ->groupBy('e.id', 'e.nombre', 'e.orden')
                ->orderBy('e.orden')
                ->selectRaw('e.id, e.nombre, COUNT(u.id) as unidades, COALESCE(SUM(u.area_sembrada),0) as area_sembrada')
                ->get()
                ->map(fn ($r) => [
                    'etapa_id'      => $r->id,
                    'etapa'         => $r->nombre,
                    'unidades'      => (int) $r->unidades,
                    'area_sembrada' => $this->ha($r->area_sembrada),
                ]);

            return [
                'finca' => [
                    'id'         => $finca->id,
                    'codigo'     => $finca->codigo,
                    'nombre'     => $finca->nombre,
                    'area_total' => $this->ha($finca->area_total),
                ],
                'totales' => [
                    'lotes'     => (int) $conteos->lotes,
                    'secciones' => (int) $conteos->secciones,
                    'unidades'  => (int) $conteos->unidades,
                ],
                'areas_ha'  => $this->formatearAreas($areas),
                'por_etapa' => $porEtapa,
            ];
        });

        return response()->json(['data' => $data]);
    }

      public function areasPorFinca(): JsonResponse
    {
        $data = Cache::remember('reportes:areas-por-finca', self::TTL, function () {
            return DB::table('fincas as f')
                ->leftJoin('lotes as l', function ($j) {
                    $j->on('l.finca_id', '=', 'f.id')->whereNull('l.deleted_at');
                })
                ->leftJoin('secciones as s', function ($j) {
                    $j->on('s.lote_id', '=', 'l.id')->whereNull('s.deleted_at');
                })
                ->leftJoin('seccion_areas as sa', 'sa.seccion_id', '=', 's.id')
                ->whereNull('f.deleted_at')
                ->groupBy('f.id', 'f.nombre')
                ->orderBy('f.nombre')
                ->selectRaw('f.id, f.nombre, ' . $this->sumasAreas())
                ->get()
                ->map(fn ($r) => ['finca_id' => $r->id, 'finca' => $r->nombre] + $this->formatearAreas($r));
        });

        return response()->json(['data' => $data]);
    }


     public function areasPorSeccion(int $id): JsonResponse
    {
        $seccion = DB::table('secciones')->where('id', $id)->whereNull('deleted_at')->first();
        if (!$seccion) {
            return $this->noEncontrado('Sección');
        }

        $a = DB::table('seccion_areas')->where('seccion_id', $id)->first();

        $sembrada    = $this->ha($a->area_sembrada ?? 0);
        $preparada   = $this->ha($a->area_preparada ?? 0);
        $sinPreparar = $this->ha($a->area_sin_preparar ?? 0);
        $disponible  = $this->ha($a->area_disponible ?? 0);
        $asignada    = $sembrada + $preparada + $sinPreparar + $disponible;

        return response()->json(['data' => [
            'seccion' => [
                'id'         => $seccion->id,
                'codigo'     => $seccion->codigo,
                'nombre'     => $seccion->nombre,
                'area_total' => $this->ha($seccion->area_total),
            ],
            'areas_ha' => [
                'sembrada'     => $sembrada,
                'preparada'    => $preparada,
                'sin_preparar' => $sinPreparar,
                'disponible'   => $disponible,
            ],
            'area_asignada_ha'    => $this->ha($asignada),
            'area_no_asignada_ha' => $this->ha((float) $seccion->area_total - $asignada),
        ]]);
    }


     private function total(string $columna, string $clave): JsonResponse
    {
        $total = Cache::remember("reportes:totales:$clave", self::TTL, function () use ($columna) {
            return $this->baseAreas()->sum("sa.$columna");
        });

        return response()->json(['data' => [
            'condicion' => $clave,
            'total_ha'  => $this->ha($total),
        ]]);
    }

    public function totalPreparadas(): JsonResponse  { return $this->total('area_preparada', 'preparadas'); }
    public function totalSembradas(): JsonResponse   { return $this->total('area_sembrada', 'sembradas'); }
    public function totalSinPreparar(): JsonResponse { return $this->total('area_sin_preparar', 'sin_preparar'); }
    public function totalDisponibles(): JsonResponse { return $this->total('area_disponible', 'disponibles'); }





public function seccionesPorEtapa(): JsonResponse
    {
        $data = Cache::remember('reportes:secciones-por-etapa', self::TTL, function () {
            return DB::table('etapas_productivas as e')
                ->leftJoin('historial_etapas as h', function ($j) {
                    $j->on('h.etapa_id', '=', 'e.id')->whereNull('h.fecha_fin');
                })
                ->leftJoin('unidades_productivas as u', function ($j) {
                    $j->on('u.id', '=', 'h.unidad_productiva_id')->whereNull('u.deleted_at');
                })
                ->groupBy('e.id', 'e.nombre', 'e.orden')
                ->orderBy('e.orden')
                ->selectRaw('e.id, e.nombre, COUNT(DISTINCT u.seccion_id) as secciones, COUNT(u.id) as unidades')
                ->get()
                ->map(fn ($r) => [
                    'etapa_id'  => $r->id,
                    'etapa'     => $r->nombre,
                    'secciones' => (int) $r->secciones,
                    'unidades'  => (int) $r->unidades,
                ])
                ->all();   
        });

        return response()->json(['data' => $data]);
    }

     public function produccionPorEtapa(): JsonResponse
    {
        $data = Cache::remember('reportes:produccion-por-etapa', self::TTL, function () {
            return DB::table('etapas_productivas as e')
                ->leftJoin('historial_etapas as h', function ($j) {
                    $j->on('h.etapa_id', '=', 'e.id')->whereNull('h.fecha_fin');
                })
                ->leftJoin('unidades_productivas as u', function ($j) {
                    $j->on('u.id', '=', 'h.unidad_productiva_id')->whereNull('u.deleted_at');
                })
                ->groupBy('e.id', 'e.nombre', 'e.orden')
                ->orderBy('e.orden')
                ->selectRaw('e.id, e.nombre, COUNT(u.id) as unidades, COALESCE(SUM(u.area_sembrada), 0) as area_sembrada')
                ->get()
                ->map(fn ($r) => [
                    'etapa_id'      => $r->id,
                    'etapa'         => $r->nombre,
                    'unidades'      => (int) $r->unidades,
                    'area_sembrada' => $this->ha($r->area_sembrada),
                ])
                ->all();
        });

        return response()->json(['data' => $data]);
    }



    public function areasPorLote(int $id): JsonResponse
    {
        $lote = DB::table('lotes')->where('id', $id)->whereNull('deleted_at')->first();
        if (!$lote) {
            return $this->noEncontrado('Lote');
        }

        $secciones = DB::table('secciones as s')
            ->leftJoin('seccion_areas as sa', 'sa.seccion_id', '=', 's.id')
            ->where('s.lote_id', $id)
            ->whereNull('s.deleted_at')
            ->groupBy('s.id', 's.codigo', 's.nombre', 's.area_total')
            ->orderBy('s.codigo')
            ->selectRaw('s.id, s.codigo, s.nombre, s.area_total, ' . $this->sumasAreas())
            ->get();

        $totales = ['sembrada' => 0, 'preparada' => 0, 'sin_preparar' => 0, 'disponible' => 0];
        $detalle = $secciones->map(function ($r) use (&$totales) {
            foreach ($totales as $k => $v) {
                $totales[$k] += (float) $r->$k;
            }
            return [
                'seccion_id' => $r->id,
                'codigo'     => $r->codigo,
                'nombre'     => $r->nombre,
                'area_total' => $this->ha($r->area_total),
            ] + $this->formatearAreas($r);
        });

        return response()->json(['data' => [
            'lote' => [
                'id'         => $lote->id,
                'codigo'     => $lote->codigo,
                'nombre'     => $lote->nombre,
                'area_total' => $this->ha($lote->area_total),
            ],
            'secciones'  => $detalle,
            'totales_ha' => array_map(fn ($v) => $this->ha($v), $totales),
        ]]);
    }


}

