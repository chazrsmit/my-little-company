<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneralController;

// Liens page
Route::get('/', [GeneralController::class, 'home'])->name('home');
Route::get('/contact', [GeneralController::class, 'contact'])->name('contact');
Route::get('/equipe', [GeneralController::class, 'equipe'])->name('equipe');
Route::get('/produits', [GeneralController::class, 'produits'])->name('produits');
Route::get('/backend', [GeneralController::class, 'backend'])->name('backend');
Route::get('/form', [GeneralController::class, 'form'])->name('form');
Route::get('/backproduits', [GeneralController::class, 'backproduits'])->name('backproduits');
Route::get('/produitform', [GeneralController::class, 'produitform'])->name('produitform');
Route::get('/messages', [GeneralController::class, 'messages'])->name('messages');


// CRUD
Route::post('/new', [GeneralController::class, 'store'])->name('add');
Route::delete('/delete/{id}', [GeneralController::class, 'destroy'])->name('destroy');
Route::post('/newProduit', [GeneralController::class, 'storeProduit'])->name('addProduit');
Route::delete('/deleteProduit/{id}', [GeneralController::class, 'destroyProduit'])->name('destroyProduit');
Route::post('/newMessage', [GeneralController::class, 'storeMessage'])->name('addMessage');
Route::delete('/deleteMessage/{id}', [GeneralController::class, 'destroyMessage'])->name('destroyMessage');

