<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

// Page d'accueil publique
Route::get('/', [HomeController::class, 'welcome'])->name('index');

// Catalogue public (boutique)
Route::get('/catalogue', [ProductController::class, 'publicIndex'])->name('products.public');
Route::get('/catalogue/{product}', [ProductController::class, 'publicShow'])->name('products.public.show');

// Routes protégées (il faut être connecté)
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.public'); // Pas de middleware auth
 {
    // CRUD complet des produits
    Route::resource('products', ProductController::class);

    // Dashboard utilisateur
    Route::get('/dashboard', [HomeController::class, 'dashboard'])
        ->name('dashboard');
    // Déconnexion
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
};

// Routes d'authentification Jetstream (login, register, etc.)
require __DIR__.'/auth.php';