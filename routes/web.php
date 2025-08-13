<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneralController;

// Liens page
Route::get('/', [GeneralController::class, 'home'])->name('home');
Route::get('/contact', [GeneralController::class, 'contact'])->name('contact');
Route::get('/equipe', [GeneralController::class, 'equipe'])->name('equipe');
Route::get('/produits', [GeneralController::class, 'produits'])->name('produits');
Route::get('/backend', [GeneralController::class, 'backend'])->name('backend');

// CRUD
Route::post('/new', [GeneralController::class, 'store'])->name('add');
Route::delete('/delete/{id}', [GeneralController::class, 'destroy'])->name('destroy');
