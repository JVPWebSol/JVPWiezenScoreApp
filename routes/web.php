<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Openbare landingspagina
Route::get('/', function () {
    return view('welcome');
});

// 2. Beveiligde routes (enkel voor ingelogde gebruikers)
Route::middleware('auth')->group(function () {
    
    // Dashboard & Spellen
    Route::get('/dashboard', [GameController::class, 'index'])->name('dashboard');
    Route::post('/games', [GameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');

    // Profielbeheer (deze die je net aanhaalde)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // De pagina om het formulier te tonen
    Route::get('/games/{game}/rounds/create', [App\Http\Controllers\GameController::class, 'createRound'])->name('rounds.create');

    // De actie om de data effectief op te slaan
    Route::post('/games/{game}/rounds', [App\Http\Controllers\GameController::class, 'storeRound'])->name('rounds.store');
    Route::patch('/games/{game}/update-name', [App\Http\Controllers\GameController::class, 'updateName'])->name('games.updateName');
    Route::post('/games/{game}/rounds', [App\Http\Controllers\GameController::class, 'storeRound'])->name('rounds.store');
    Route::delete('/games/{game}/rounds/last', [App\Http\Controllers\GameController::class, 'destroyLastRound'])->name('rounds.destroyLast');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');
});

// 3. Auth logica (Login, Register, etc.)
require __DIR__.'/auth.php';

