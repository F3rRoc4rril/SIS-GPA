<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Security\UserController;
use App\Http\Controllers\Admin\Security\RoleController;
use App\Http\Controllers\Admin\Academic\TeacherController;
use App\Http\Controllers\Admin\Academic\StudentController;
use App\Http\Controllers\Admin\Academic\ParentController;

/*
|--------------------------------------------------------------------------
| Rutas Administrativas
|--------------------------------------------------------------------------
| Todas las rutas aquí requieren autenticación y el rol "Administrador".
| Prefijo: /admin
|
*/

Route::prefix('admin')
    ->middleware(['auth', 'verified', 'role:Administrador'])
    ->name('admin.')
    ->group(function () {

        // Panel principal
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Módulo de Seguridad
        Route::prefix('security')->name('security.')->group(function () {
            // CRUD de Usuarios
            Route::resource('users', UserController::class);
            // CRUD de Roles
            Route::resource('roles', RoleController::class);
        });

        // Módulo Académico
        Route::prefix('academic')->name('academic.')->group(function () {
            // CRUD de Docentes
            Route::resource('teachers', TeacherController::class);
            // CRUD de Alumnos
            Route::resource('students', StudentController::class);
            // CRUD de Apoderados
            Route::resource('parents', ParentController::class);
        });

    });
