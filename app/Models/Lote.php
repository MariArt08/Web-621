<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['finca_id', 'codigo', 'nombre', 'area_total', 'estado'];

    protected $casts = [
        'area_total' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function finca(): BelongsTo
    {
        return $this->belongsTo(Finca::class);
    }

    public function secciones(): HasMany
    {
        // La clase Seccion la crea Naraly
        // para que no marque error mientras su rama no esté integrada.
        return $this->hasMany('App\\Models\\Seccion');
    }
}
