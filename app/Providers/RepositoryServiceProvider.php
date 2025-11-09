<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //libros
        $this->app->bind(
            \App\Domain\Books\Repositories\BookRepository::class,
            \App\Models\Infrastructure\Persistence\Eloquent\Repositories\EloquentBookRepository::class
        );


        //prestamo
        $this->app->bind(
            \App\Domain\Loans\Repositories\LoanRepository::class,
            \App\Models\Infrastructure\Persistence\Eloquent\Repositories\EloquentLoanRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
