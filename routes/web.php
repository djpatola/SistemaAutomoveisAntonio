<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutomovelWebController;

Route::get('/', [AutomovelWebController::class, 'index'])->name('automoveis.index');
Route::get('/automoveis', [AutomovelWebController::class, 'index'])->name('automoveis.index');
Route::get('/automoveis/create', [AutomovelWebController::class, 'create'])->name('automoveis.create');
Route::post('/automoveis', [AutomovelWebController::class, 'store'])->name('automoveis.store');
Route::get('/automoveis/{id}/edit', [AutomovelWebController::class, 'edit'])->name('automoveis.edit');
Route::put('/automoveis/{id}', [AutomovelWebController::class, 'update'])->name('automoveis.update');
Route::delete('/automoveis/{id}', [AutomovelWebController::class, 'destroy'])->name('automoveis.destroy');

Route::get('/', function () {
    return view('home');
})->name('home');
