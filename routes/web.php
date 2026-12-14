<?php

use App\Http\Controllers\AulaController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EdicionController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\SoftwareMaterialesController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Cursos
    Route::get('/cursos', [CursoController::class, 'index'])
        ->middleware('permiso:cursos,lectura')
        ->name('cursos');
    Route::get('/cursos/create', [CursoController::class, 'create'])
        ->middleware('permiso:cursos,escritura')
        ->name('cursos.create');
    Route::post('/cursos', [CursoController::class, 'store'])
        ->middleware('permiso:cursos,escritura')
        ->name('cursos.store');
    Route::get('/cursos/{curso}', [CursoController::class, 'show'])
        ->middleware('permiso:cursos,lectura')
        ->name('cursos.show');
    Route::get('/cursos/{curso}/edit', [CursoController::class, 'edit'])
        ->middleware('permiso:cursos,escritura')
        ->name('cursos.edit');
    Route::put('/cursos/{curso}', [CursoController::class, 'update'])
        ->middleware('permiso:cursos,escritura')
        ->name('cursos.update');
    Route::delete('/cursos/{curso}', [CursoController::class, 'destroy'])
        ->middleware('permiso:cursos,escritura')
        ->name('cursos.destroy');

    // Profesores
    Route::get('/profesores', [ProfesorController::class, 'index'])
        ->middleware('permiso:profesores,lectura')
        ->name('profesores');
    Route::get('/profesores/create', [ProfesorController::class, 'create'])
        ->middleware('permiso:profesores,escritura')
        ->name('profesores.create');
    Route::post('/profesores', [ProfesorController::class, 'store'])
        ->middleware('permiso:profesores,escritura')
        ->name('profesores.store');
    Route::get('/profesores/{profesor}/edit', [ProfesorController::class, 'edit'])
        ->middleware('permiso:profesores,escritura')
        ->name('profesores.edit');
    Route::put('/profesores/{profesor}', [ProfesorController::class, 'update'])
        ->middleware('permiso:profesores,escritura')
        ->name('profesores.update');
    Route::delete('/profesores/{profesor}', [ProfesorController::class, 'destroy'])
        ->middleware('permiso:profesores,escritura')
        ->name('profesores.destroy');

    // Ediciones
    Route::get('/ediciones', [EdicionController::class, 'index'])
        ->middleware('permiso:ediciones,lectura')
        ->name('ediciones');
    Route::get('/ediciones/create', [EdicionController::class, 'create'])
        ->middleware('permiso:ediciones,escritura')
        ->name('ediciones.create');
    Route::post('/ediciones', [EdicionController::class, 'store'])
        ->middleware('permiso:ediciones,escritura')
        ->name('ediciones.store');
    Route::get('/ediciones/{edicion}', [EdicionController::class, 'show'])
        ->middleware('permiso:ediciones,lectura')
        ->name('ediciones.show');
    Route::get('/ediciones/{edicion}/edit', [EdicionController::class, 'edit'])
        ->middleware('permiso:ediciones,escritura')
        ->name('ediciones.edit');
    Route::put('/ediciones/{edicion}', [EdicionController::class, 'update'])
        ->middleware('permiso:ediciones,escritura')
        ->name('ediciones.update');
    Route::delete('/ediciones/{edicion}', [EdicionController::class, 'destroy'])
        ->middleware('permiso:ediciones,escritura')
        ->name('ediciones.destroy');

    // Aulas
    Route::get('/aulas', [AulaController::class, 'index'])
        ->middleware('permiso:aulas,lectura')
        ->name('aulas');
    Route::get('/aulas/create', [AulaController::class, 'create'])
        ->middleware('permiso:aulas,escritura')
        ->name('aulas.create');
    Route::post('/aulas', [AulaController::class, 'store'])
        ->middleware('permiso:aulas,escritura')
        ->name('aulas.store');
    Route::get('/aulas/{aula}/edit', [AulaController::class, 'edit'])
        ->middleware('permiso:aulas,escritura')
        ->name('aulas.edit');
    Route::put('/aulas/{aula}', [AulaController::class, 'update'])
        ->middleware('permiso:aulas,escritura')
        ->name('aulas.update');
    Route::delete('/aulas/{aula}', [AulaController::class, 'destroy'])
        ->middleware('permiso:aulas,escritura')
        ->name('aulas.destroy');

    // Turnos
    Route::get('/turnos', [TurnoController::class, 'index'])
        ->middleware('permiso:turnos,lectura')
        ->name('turnos');
    Route::get('/turnos/create', [TurnoController::class, 'create'])
        ->middleware('permiso:turnos,escritura')
        ->name('turnos.create');
    Route::post('/turnos', [TurnoController::class, 'store'])
        ->middleware('permiso:turnos,escritura')
        ->name('turnos.store');
    Route::get('/turnos/{turno}/edit', [TurnoController::class, 'edit'])
        ->middleware('permiso:turnos,escritura')
        ->name('turnos.edit');
    Route::put('/turnos/{turno}', [TurnoController::class, 'update'])
        ->middleware('permiso:turnos,escritura')
        ->name('turnos.update');
    Route::delete('/turnos/{turno}', [TurnoController::class, 'destroy'])
        ->middleware('permiso:turnos,escritura')
        ->name('turnos.destroy');

    // Usuarios (solo super_admin)
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users');

        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Permisos por rol (solo super_admin)
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/permisos', [PermisoController::class, 'index'])->name('permisos');

        Route::put('/permisos', [PermisoController::class, 'update'])->name('permisos.update');
    });

    // To-do
    Route::get('/todo', [TodoController::class, 'index'])->name('todo.index');
    Route::post('/todo', [TodoController::class, 'store'])->name('todo.store');
    Route::patch('/todo/{tarea}', [TodoController::class, 'update'])->name('todo.update');
    Route::delete('/todo/{tarea}', [TodoController::class, 'destroy'])->name('todo.destroy');

    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::get('/chat/{conversacion}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{conversacion}/mensajes', [ChatController::class, 'mensajes'])->name('chat.mensajes');
    Route::post('/chat/{conversacion}/mensajes', [ChatController::class, 'storeMensaje'])->name('chat.mensajes.store');

    // Software y materiales del pliego
    Route::get('/software-materiales', [SoftwareMaterialesController::class, 'index'])
        ->middleware('permiso:pliego,lectura')
        ->name('pliego');
    Route::put('/cursos/{curso}/pliego', [SoftwareMaterialesController::class, 'update'])
        ->middleware('permiso:pliego,escritura')
        ->name('cursos.pliego.update');
    Route::post('/software', [SoftwareMaterialesController::class, 'storeSoftware'])
        ->middleware('permiso:pliego,escritura')
        ->name('software.store');
    Route::delete('/software/{software}', [SoftwareMaterialesController::class, 'destroySoftware'])
        ->middleware('permiso:pliego,escritura')
        ->name('software.destroy');
    Route::post('/materiales', [SoftwareMaterialesController::class, 'storeMaterial'])
        ->middleware('permiso:pliego,escritura')
        ->name('materiales.store');
    Route::delete('/materiales/{material}', [SoftwareMaterialesController::class, 'destroyMaterial'])
        ->middleware('permiso:pliego,escritura')
        ->name('materiales.destroy');
});

require __DIR__.'/settings.php';
