<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\DashboardController;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

// Dashboard (Paso 3)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Eliminar usuario (Paso 6)
Route::get('/dashboard/delete/{id}', [DashboardController::class, 'delete'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.delete');

// Crear usuario (Paso 7)
Route::post('/dashboard/store', [DashboardController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.store');

// Ver usuario (Paso 8)
Route::get('/dashboard/show/{id}', [DashboardController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.show');

// Actualizar usuario
Route::get('/dashboard/update/{id}', [DashboardController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.update');

// Rutas de Posts (Paso 9)
use App\Http\Controllers\PostController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/posts/edit/{id}', [PostController::class, 'edit'])->name('posts.edit');
    Route::post('/posts/update/{id}', [PostController::class, 'update'])->name('posts.update');
    Route::get('/posts/delete/{id}', [PostController::class, 'destroy'])->name('posts.delete');
});




require __DIR__.'/settings.php';


