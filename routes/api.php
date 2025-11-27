<?php

use App\Http\Controllers\Api\BooksApiController;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;


Route::get('/books', [BooksApiController::class, 'index']);
