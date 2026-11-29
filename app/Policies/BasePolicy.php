<?php

namespace App\Policies;

use App\Models\User;

abstract class BasePolicy
{
    /**
     * Nombre del permiso base del módulo (ej: "fincas.gestionar")
     */
    abstract protected function permisoBase(): string;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo($this->permisoBase()) || $user->hasPermissionTo('reportes.ver');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo($this->permisoBase()) || $user->hasPermissionTo('reportes.ver');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo($this->permisoBase());
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo($this->permisoBase());
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo($this->permisoBase());
    }
}