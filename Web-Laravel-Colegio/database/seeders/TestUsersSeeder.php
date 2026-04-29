<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Teacher;
use App\Models\ParentProfile;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Crear Usuario Docente
        $docenteUser = User::firstOrCreate(
            ['email' => 'docente@colegio.com'],
            [
                'name' => 'Profesor Juan',
                'password' => Hash::make('password123'),
            ]
        );
        $docenteUser->assignRole('Docente');
        Teacher::firstOrCreate([
            'user_id' => $docenteUser->id,
            'specialty' => 'Matemáticas',
        ]);

        // 2. Crear Usuario Apoderado
        $apoderadoUser = User::firstOrCreate(
            ['email' => 'apoderado@colegio.com'],
            [
                'name' => 'Papá Carlos',
                'password' => Hash::make('password123'),
            ]
        );
        $apoderadoUser->assignRole('Apoderado');
        $parent = ParentProfile::firstOrCreate([
            'user_id' => $apoderadoUser->id,
            'relationship' => 'Padre',
        ]);

        // 3. Crear Usuario Alumno
        $alumnoUser = User::firstOrCreate(
            ['email' => 'alumno@colegio.com'],
            [
                'name' => 'Alumno Luis',
                'password' => Hash::make('password123'),
            ]
        );
        $alumnoUser->assignRole('Alumno');
        Student::firstOrCreate([
            'user_id' => $alumnoUser->id,
            'parent_profile_id' => $parent->id,
            'enrollment_code' => 'ALU-2026-001',
            'status' => 'active',
        ]);

        // Imprimir credenciales en consola
        $this->command->info("Usuarios de prueba creados exitosamente:");
        $this->command->info("- Docente:   docente@colegio.com / password123");
        $this->command->info("- Apoderado: apoderado@colegio.com / password123");
        $this->command->info("- Alumno:    alumno@colegio.com / password123");
    }
}
