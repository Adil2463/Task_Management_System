<?php

use App\Http\Controllers\LogoutController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('tasks' , TaskController::class);
    Route::patch('/tasks/{id}/status' , [TaskController::class , 'updateStatus'])->name('tasks.status');

});


Route::post('/logout' , [LogoutController::class , 'destroy'])->name('logout');

require __DIR__.'/settings.php';
    