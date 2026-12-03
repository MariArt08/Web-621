<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seccion extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'secciones';

    protected $fillable = [
        'lote_id',
        'codigo',
        'nombre',
        'area_total',
        'estado_utilizacion',
        'fecha_registro',
    ];

    protected $casts = [
        'area_total' => 'decimal:2',
        'fecha_registro' => 'date',
    ];

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }

    public function areas(): HasOne
    {
        return $this->hasOne(SeccionArea::class);
    }

    public function unidadesProductivas(): HasMany
    {
        return $this->hasMany(UnidadProductiva::class);
    }
}
