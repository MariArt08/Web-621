<?php

namespace App\Policies;

class FincaPolicy extends BasePolicy
{
    protected function permisoBase(): string
    {
        return 'fincas.gestionar';
    }
}