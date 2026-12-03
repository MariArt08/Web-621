<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialEtapa extends Model
{
    protected $table = 'historial_etapas';

    protected $fillable = [
        'unidad_productiva_id', 'etapa_id', 'fecha_inicio',
        'fecha_fin', 'observaciones', 'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function unidadProductiva(): BelongsTo
    {
        return $this->belongsTo(UnidadProductiva::class, 'unidad_productiva_id');
    }

    public function etapa(): BelongsTo
    {
        return $this->belongsTo(EtapaProductiva::class, 'etapa_id');
    }
}
