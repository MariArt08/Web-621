<?php

namespace App\Policies;

class AreaPolicy extends BasePolicy
{
    protected function permisoBase(): string
    {
        return 'areas.gestionar';
    }
}