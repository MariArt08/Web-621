<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        // Permisos por módulo
        $permisos = [
            'fincas.gestionar',
            'lotes.gestionar',
            'secciones.gestionar',
            'areas.gestionar',
            'etapas.gestionar',
            'unidades.gestionar',
            'reportes.ver',
            'usuarios.gestionar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $supervisor = Role::firstOrCreate(['name' => 'supervisor', 'guard_name' => 'web']);
        $tecnico = Role::firstOrCreate(['name' => 'tecnico', 'guard_name' => 'web']);
        $consulta = Role::firstOrCreate(['name' => 'consulta', 'guard_name' => 'web']);

        // Asignación de permisos
        $admin->syncPermissions($permisos);

        $supervisor->syncPermissions([
            'fincas.gestionar',
            'lotes.gestionar',
            'secciones.gestionar',
            'areas.gestionar',
            'etapas.gestionar',
            'unidades.gestionar',
            'reportes.ver',
        ]);

        $tecnico->syncPermissions([
            'secciones.gestionar',
            'areas.gestionar',
            'unidades.gestionar',
            'reportes.ver',
        ]);

        $consulta->syncPermissions([
            'reportes.ver',
        ]);
    }
}