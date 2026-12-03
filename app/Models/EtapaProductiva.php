<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EtapaProductiva extends Model
{
    protected $table = 'etapas_productivas';

    protected $fillable = ['nombre', 'descripcion', 'orden', 'estado'];

    protected $casts = [
        'estado' => 'boolean',
        'orden' => 'integer',
    ];

    public function historial(): HasMany
    {
        return $this->hasMany(HistorialEtapa::class, 'etapa_id');
    }
}
