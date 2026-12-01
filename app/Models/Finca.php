<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Finca extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre', 'codigo', 'ubicacion',
        'area_total', 'estado', 'fecha_registro',
    ];

    protected $casts = [
        'area_total' => 'decimal:2',
        'estado' => 'boolean',
        'fecha_registro' => 'date',
    ];

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class);
    }
}
