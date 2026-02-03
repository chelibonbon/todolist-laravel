<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TugasController;

Route::resource('tugas', TugasController::class)->except(['create', 'edit', 'show']);

Route::get('/', function () {
    return redirect('/tugas');
})->name('home');

Route::post('tugas/{id}/restore', [TugasController::class, 'restore'])
    ->name('tugas.restore');

Route::patch('tugas/{id}/toggle-status', [TugasController::class, 'toggleStatus'])
    ->name('tugas.toggleStatus');

