<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

require __DIR__.'/auth.php';
Route::get('/', function () {
    return redirect('/login');
});









use App\Http\Controllers\ChatController;


Route::get('/ai', [ChatController::class, 'index'])
    ->middleware(['auth'])
    ->name('ai');


Route::post('/chat', [ChatController::class, 'chat'])
    ->middleware(['auth'])
    ->name('chat.send');


Route::get('/history', [ChatController::class, 'history'])
    ->middleware(['auth'])
    ->name('chat.history');


Route::post('/new-chat', [ChatController::class, 'newChat'])
    ->middleware(['auth'])
    ->name('chat.new');


Route::get('/chat/{id}', [ChatController::class, 'loadChat'])
    ->middleware(['auth'])
    ->name('chat.load');


Route::delete('/chat/{id}', [ChatController::class, 'deleteChat'])
    ->middleware(['auth'])
    ->name('chat.delete');