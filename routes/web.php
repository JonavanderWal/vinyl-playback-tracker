<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecognitionController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

// De startpagina is Mijn collectie (wie niet is ingelogd, gaat eerst naar het inlogscherm).
Route::redirect('/', '/records');

Route::middleware('auth')->group(function () {
    // Breeze stuurt na het inloggen naar het dashboard; dat is bij deze app Mijn collectie.
    Route::redirect('/dashboard', '/records')->name('dashboard');

    Route::resource('records', RecordController::class)->except('show');

    Route::get('/upload', [RecognitionController::class, 'create'])->name('recognitions.create');
    Route::post('/upload', [RecognitionController::class, 'store'])->name('recognitions.store');
    Route::get('/upload/resultaat', [RecognitionController::class, 'result'])->name('recognitions.result');
    Route::post('/upload/resultaat', [RecognitionController::class, 'choose'])->name('recognitions.choose');

    Route::get('/statistieken', [StatisticsController::class, 'index'])->name('statistics.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
