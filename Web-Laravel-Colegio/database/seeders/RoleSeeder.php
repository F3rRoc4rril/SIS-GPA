<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permisos base para visualizar menús (podemos agregar más detallados después)
        $permAdmin = Permission::firstOrCreate(['name' => 'ver menu admin', 'guard_name' => 'web']);
        $permDocente = Permission::firstOrCreate(['name' => 'ver menu docente', 'guard_name' => 'web']);
        $permAlumno = Permission::firstOrCreate(['name' => 'ver menu alumno', 'guard_name' => 'web']);
        $permApoderado = Permission::firstOrCreate(['name' => 'ver menu apoderado', 'guard_name' => 'web']);

        // Roles Principales
        $roleAdmin = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']);
        $roleDocente = Role::firstOrCreate(['name' => 'Docente', 'guard_name' => 'web']);
        $roleAlumno = Role::firstOrCreate(['name' => 'Alumno', 'guard_name' => 'web']);
        $roleApoderado = Role::firstOrCreate(['name' => 'Apoderado', 'guard_name' => 'web']);

        // Asignar permisos a roles (El admin puede ver su panel, y si quieres luego los demás)
        $roleAdmin->syncPermissions([$permAdmin]);
        $roleDocente->syncPermissions([$permDocente]);
        $roleAlumno->syncPermissions([$permAlumno]);
        $roleApoderado->syncPermissions([$permApoderado]);
    }
}
