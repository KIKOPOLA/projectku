<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('game.index');
});

// Auth routes di file terpisah
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/index', [ProjectController::class, 'index'])->name('index');

    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Game Routes
    Route::get('/game', [\App\Http\Controllers\GameController::class, 'index'])->name('game.index');
    Route::get('/game/state', [\App\Http\Controllers\GameController::class, 'state']);
    Route::post('/game/explore', [\App\Http\Controllers\ActionController::class, 'explore'])->middleware('throttle:30,1');
    Route::post('/game/sell', [\App\Http\Controllers\InventoryController::class, 'sell'])->middleware('throttle:30,1');
    Route::post('/game/buy', [\App\Http\Controllers\InventoryController::class, 'buy'])->middleware('throttle:30,1');
    Route::post('/game/gacha/pull', [\App\Http\Controllers\GachaController::class, 'pull'])->middleware('throttle:20,1');
    Route::post('/game/team', [\App\Http\Controllers\TeamController::class, 'setTeam'])->middleware('throttle:30,1');
    Route::post('/game/character/sell', [\App\Http\Controllers\TeamController::class, 'sellCharacter'])->middleware('throttle:30,1');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
