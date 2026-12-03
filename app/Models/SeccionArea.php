<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeccionArea extends Model
{
    use HasFactory;

    protected $table = 'seccion_areas';

    protected $fillable = [
        'seccion_id',
        'area_sin_preparar',
        'area_preparada',
        'area_sembrada',
        'area_disponible',
    ];

    protected $casts = [
        'area_sin_preparar' => 'decimal:2',
        'area_preparada' => 'decimal:2',
        'area_sembrada' => 'decimal:2',
        'area_disponible' => 'decimal:2',
    ];

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class);
    }
}
