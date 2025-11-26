<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\BooksController;
use App\Http\Controllers\Admin\BookCrudController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Loans\MyLoansController;
use App\Http\Controllers\Admin\LoanAdminController;
use App\Http\Controllers\Api\BookApiController;

use App\Http\Controllers\Admin\StatsController;


Route::prefix('api')->name('api.')->group(function () {
    Route::get('/books', [BookApiController::class,'index'])->name('books.index');
});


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


Route::middleware(['auth','role:admin|librarian'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/loans', [LoanAdminController::class, 'index'])->name('loans.index');
        Route::post('/loans/{loan}/approve', [LoanAdminController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/return',  [LoanAdminController::class, 'forceReturn'])->name('loans.return');
        Route::get('/stats', [StatsController::class, 'index'])->name('stats.index');
        Route::get('/stats/export', [StatsController::class, 'export'])->name('stats.export');

    });

    Route::middleware(['auth','role:admin'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/users',        [UserRoleController::class,'index'])->name('users.index');
        Route::get('/users/{user}', [UserRoleController::class,'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserRoleController::class,'update'])->name('users.update');
    });

    Route::middleware(['auth'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::resource('books', BookCrudController::class);
    });


    Route::middleware(['auth'])->group(function () {
    Route::get('/mis-prestamos', [MyLoansController::class, 'index'])->name('loans.mine');
    Route::post('/prestamos', [MyLoansController::class, 'store'])->name('loans.request');
    Route::post('/prestamos/{loan}/devolver', [MyLoansController::class, 'return'])->name('loans.return');
});



    Route::middleware(['auth','role:admin'])
        ->get('/admin/dashboard', fn() => view('admin.dashboard'))
        ->name('admin.dashboard');

    Route::middleware(['auth','role:librarian'])
        ->get('/librarian/dashboard', fn() => view('librarian.dashboard'))
        ->name('librarian.dashboard');

    Route::middleware(['auth'])
        ->get('/reader/dashboard', fn() => view('reader.dashboard'))
        ->name('reader.dashboard');



require __DIR__.'/auth.php';
