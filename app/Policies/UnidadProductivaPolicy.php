<?php

namespace App\Policies;

class UnidadProductivaPolicy extends BasePolicy
{
    protected function permisoBase(): string
    {
        return 'unidades.gestionar';
    }
}
