<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MailController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/inbox', [MailController::class, 'inbox'])
        ->name('mail.inbox');

    Route::get('/sent', [MailController::class, 'sent'])
        ->name('mail.sent');

    Route::get('/compose', [MailController::class, 'compose'])
        ->name('mail.compose');
});



Route::middleware('auth')->group(function () {

    Route::get('/inbox', [MailController::class, 'inbox'])
        ->name('mail.inbox');

    Route::get('/sent', [MailController::class, 'sent'])
        ->name('mail.sent');

    Route::get('/mail/{id}', [MailController::class, 'show'])
        ->name('mail.show');
    Route::post('/mail', [MailController::class, 'store'])
        ->name('mail.store');

        Route::get('/attachment/{id}/download', [MailController::class, 'download'])
    ->name('mail.download');

});
require __DIR__.'/auth.php';


