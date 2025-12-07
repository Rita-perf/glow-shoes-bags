<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

// Page d'accueil publique
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

// Catalogue public (boutique)
Route::get('/catalogue', [ProductController::class, 'publicIndex'])->name('products.public');
Route::get('/catalogue/{product}', [ProductController::class, 'publicShow'])->name('products.public.show');

// Routes protégées (il faut être connecté)
Route::middleware('auth')->group(function () {
    // CRUD complet des produits
    Route::resource('products', ProductController::class);

    // Dashboard utilisateur
    Route::get('/dashboard', [HomeController::class, 'dashboard'])
        ->name('dashboard');
});

// Routes d'authentification Jetstream (login, register, etc.)
require __DIR__.'/auth.php';
