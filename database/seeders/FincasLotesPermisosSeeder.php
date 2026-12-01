<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class FincasLotesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = Role::where('name', 'admin')->firstOrFail();
        $guard = $admin->guard_name;

        foreach (['fincas.gestionar', 'lotes.gestionar'] as $nombre) {
            $permiso = Permission::firstOrCreate([
                'name' => $nombre,
                'guard_name' => $guard,
            ]);
            $admin->givePermissionTo($permiso);
        }
    }
}
