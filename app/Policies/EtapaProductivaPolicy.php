<?php

namespace App\Policies;

class EtapaProductivaPolicy extends BasePolicy
{
    protected function permisoBase(): string
    {
        return 'etapas.gestionar';
    }
}