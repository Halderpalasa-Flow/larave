<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
|
| Ici sont définies toutes les routes de l'application.
| Les noms sont en français pour correspondre à la vue.
|
*/

// ============================================
// ROUTES PUBLIQUES DU PORTFOLIO
// ============================================

// Page d'accueil du portfolio
Route::get('/', [PortfolioController::class, 'index'])->name('accueil');

// Route pour afficher un projet individuel (détail)
Route::get('/projet/{slug}', [PortfolioController::class, 'project'])->name('projet.show');

// ============================================
// ROUTES DU FORMULAIRE DE CONTACT
// ============================================

// Envoi du formulaire de contact
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');

// ============================================
// ROUTES ADMINISTRATION (optionnel)
// ============================================

Route::prefix('admin')->name('admin.')->group(function () {
    // Gestion des projets
    Route::get('/projets', [AdminController::class, 'index'])->name('projets.index');
    Route::get('/projets/create', [AdminController::class, 'create'])->name('projets.create');
    Route::post('/projets', [AdminController::class, 'store'])->name('projets.store');
    Route::get('/projets/{id}/edit', [AdminController::class, 'edit'])->name('projets.edit');
    Route::put('/projets/{id}', [AdminController::class, 'update'])->name('projets.update');
    Route::delete('/projets/{id}', [AdminController::class, 'destroy'])->name('projets.destroy');
    
    // Gestion des messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');
});