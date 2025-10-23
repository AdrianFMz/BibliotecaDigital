<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Domain\Books\Repositories\BookRepository::class,
            \App\Models\Infrastructure\Persistence\Eloquent\Repositories\EloquentBookRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
