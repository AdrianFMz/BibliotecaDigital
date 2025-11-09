<?php

namespace App\Models\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Books\Repositories\BookRepository;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentBookRepository implements BookRepository
{
    /**
     * Busca y pagina libros con filtros opcionales.
     *
     * Espera keys: title, author, genre, isbn
     */
    public function search(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $q = BookModel::query();

        if (!empty($filters['title'])) {
            $q->where('title', 'like', '%'.$filters['title'].'%');
        }
        if (!empty($filters['author'])) {
            $q->where('author', 'like', '%'.$filters['author'].'%');
        }
        if (!empty($filters['genre'])) {
            $q->where('genre', 'like', '%'.$filters['genre'].'%');
        }
        if (!empty($filters['isbn'])) {
            $q->where('isbn', 'like', '%'.$filters['isbn'].'%');
        }

        return $q->orderBy('title')
                 ->paginate($perPage)
                 ->withQueryString();
    }
}

