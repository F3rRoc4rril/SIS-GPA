<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea el rol Administrador y un usuario con ese rol.
     */
    public function run(): void
    {
        // Limpiar cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear el rol Administrador si no existe
        $rolAdmin = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']);

        // Crear usuario administrador si no existe
        $admin = User::firstOrCreate(
            ['email' => 'admin@colegio.com'],
            [
                'name'              => 'Administrador',
                'password'          => Hash::make('admin1234'),
                'email_verified_at' => now(),
            ]
        );

        // Asignar rol
        $admin->assignRole($rolAdmin);

        $this->command->info('✅ Usuario administrador creado:');
        $this->command->line('   Email:    admin@colegio.com');
        $this->command->line('   Password: admin1234');
        $this->command->line('   Rol:      Administrador');
    }
}
