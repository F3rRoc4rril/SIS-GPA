<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});



// Autenticación (Breeze)
require __DIR__ . '/auth.php';

// Área administrativa
require __DIR__ . '/admin.php';

// Dashboard genérico (Redirige según el rol o muestra la vista por defecto)
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = \Illuminate\Support\Facades\Auth::user();
    if ($user->hasRole('Administrador')) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
