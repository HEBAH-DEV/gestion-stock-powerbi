<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\CategorieController;
use App\Http\Controllers\admin\ArticleController;
use App\Http\Controllers\admin\FournisseurController;
use App\Http\Controllers\admin\EntreeController;
use App\Http\Controllers\admin\DivisionController;
use App\Http\Controllers\admin\SortieController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

// Inclusion des routes d'authentification
require __DIR__ . '/auth.php';

// Groupe de routes accessibles uniquement aux utilisateurs connectés
Route::middleware(['auth'])->group(function () {

    // ✅ Routes accessibles à tous les utilisateurs (admin + user)
 Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    Route::get('/entrees', [EntreeController::class, 'index'])->name('entrees.index');
    Route::post('/entrees', [EntreeController::class, 'store'])->name('entrees.store');
    Route::get('/get-articles/{categorieId}', [EntreeController::class, 'getArticles'])->name('entrees.articles');
    Route::put('/entrees/{id}', [EntreeController::class, 'update'])->name('entrees.update');
    Route::delete('/entrees/{id}', [EntreeController::class, 'destroy'])->name('entrees.destroy');
    Route::get('/entrees/export/pdf/{date}', [EntreeController::class, 'exportPDF'])->name('entrees.export.pdf');

    Route::get('/sorties', [SortieController::class, 'index'])->name('sorties.index');
    Route::post('/sorties', [SortieController::class, 'store'])->name('sorties.store');
    Route::get('/sorties/{sortie}', [SortieController::class, 'show'])->name('sorties.show');
    Route::put('/sorties/{sortie}', [SortieController::class, 'update'])->name('sorties.update');
    Route::delete('/sorties/{sortie}', [SortieController::class, 'destroy'])->name('sorties.destroy');
    Route::get('/sorties/export', [SortieController::class, 'export'])->name('sorties.export');
    Route::get('/sorties/export/pdf', [SortieController::class, 'exportPdf'])->name('sorties.export.pdf');

    Route::get('/utilisateurs', function () {
        return view('users');
    })->name('utilisateurs');

    // ✅ Routes réservées uniquement à l'admin
    Route::middleware(['is_admin'])->group(function () {

        Route::get('/categories', [CategorieController::class, 'categoriesPage'])->name('categories.page');
        Route::post('/categories/store', [CategorieController::class, 'store'])->name('categories.store');
        Route::put('/categories/update/{id}', [CategorieController::class, 'update'])->name('categories.update');
        Route::delete('/categories/delete/{id}', [CategorieController::class, 'destroy'])->name('categories.destroy');

        Route::resource('fournisseurs', FournisseurController::class);
        Route::resource('divisions', DivisionController::class)->except(['show']);
    });
});


Route::middleware(['auth'])->group(function () {
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::post('users/{id}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
});

use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

