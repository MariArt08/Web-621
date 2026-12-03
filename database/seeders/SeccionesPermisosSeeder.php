<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SeccionesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        Permission::firstOrCreate(['name' => 'secciones.gestionar']);

        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->givePermissionTo('secciones.gestionar');
        }
    }
}
