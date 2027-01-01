<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');
Route::get('/installation-cuisine', fn () => view('services.cuisine'))->name('installation-cuisine');
Route::get('/montage-meuble', fn () => view('services.meuble'))->name('montage-meuble');
Route::get('/bricolage', fn () => view('bricolage'))->name('bricolage');
Route::get('/realisations', fn () => view('realisations'))->name('realisations');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/mentions-legales', [PageController::class, 'mentionsLegales'])->name('mentions-legales');
Route::get('/politique-de-confidentialite', [PageController::class, 'confidentialite'])->name('confidentialite');

Route::prefix('admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/pipeline', fn () => view('admin.pipeline'))->name('admin.pipeline');
    Route::get('/portfolio', fn () => view('admin.portfolio'))->name('admin.portfolio');
    Route::get('/factures', fn () => view('admin.factures'))->name('admin.factures');
    Route::get('/planning', fn () => view('admin.planning'))->name('admin.planning');
});