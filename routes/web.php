<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\BooksController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/catalogo', [BooksController::class, 'index'])->name('books.index');
Route::view('/contacto', 'web.contacto')->name('contact');
Route::view('/acerca', 'web.acerca')->name('about');

// Rutas autenticadas (dashboard)
Route::middleware(['auth','verified'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

// Admin protegido SIN alias de Spatie (bloqueo inline por rol)
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        return view('admin.dashboard');
    })->name('admin.dashboard');
});




require __DIR__.'/auth.php';
