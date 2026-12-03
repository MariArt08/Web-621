<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnidadProductiva extends Model
{
    use SoftDeletes;

    protected $table = 'unidades_productivas';

    protected $fillable = ['seccion_id', 'codigo', 'area_sembrada', 'fecha_siembra', 'estado'];

    protected $casts = [
        'area_sembrada' => 'decimal:2',
        'fecha_siembra' => 'date',
    ];

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class, 'seccion_id');
    }

    public function historial(): HasMany
    {
        return $this->hasMany(HistorialEtapa::class, 'unidad_productiva_id');
    }

    // La etapa activa es la que no tiene fecha_fin
    public function etapaActual(): HasOne
    {
        return $this->hasOne(HistorialEtapa::class, 'unidad_productiva_id')
            ->whereNull('fecha_fin');
    }
}
