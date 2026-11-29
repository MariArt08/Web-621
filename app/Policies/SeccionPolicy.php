<?php

namespace App\Policies;

class SeccionPolicy extends BasePolicy
{
    protected function permisoBase(): string
    {
        return 'secciones.gestionar';
    }
}