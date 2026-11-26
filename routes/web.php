<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MapSchemeSvgController;
use App\Http\Controllers\AjaxController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MapSchemeSvgController::class, 'home'])->name('home');

Route::middleware('auth')->group(function () {
	Route::get('/add', [MapSchemeSvgController::class, 'add'])->name('add');
	Route::get('/set', [MapSchemeSvgController::class, 'set'])->name('set');
	Route::get('/scheme/{id}', [MapSchemeSvgController::class, 'scheme'])->name('scheme');
	Route::get('/monitoring/{id}', [MapSchemeSvgController::class, 'monitoring'])->name('monitoring');
	Route::post('change_scheme', [MapSchemeSvgController::class, 'changesave'])->name('change_scheme');
	Route::post('ajax', [AjaxController::class, 'ajax'])->name('ajax');
});

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});*/

Route::get('register', [RegisteredUserController::class, 'create'])
	->name('register');

Route::post('register', [RegisteredUserController::class, 'store']);

require __DIR__.'/auth.php';
