<?php

namespace App\Policies;

class LotePolicy extends BasePolicy
{
    protected function permisoBase(): string
    {
        return 'lotes.gestionar';
    }
}