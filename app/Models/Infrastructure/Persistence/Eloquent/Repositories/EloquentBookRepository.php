<?php

namespace App\Models\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Books\Repositories\BookRepository;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentBookRepository implements BookRepository
{
    public function search(array $f, int $perPage = 12): LengthAwarePaginator
    {
        $q = BookModel::query();

        if (!empty($f['title']))  $q->where('title', 'like', '%'.$f['title'].'%');
        if (!empty($f['author'])) $q->where('author','like', '%'.$f['author'].'%');
        if (!empty($f['genre']))  $q->where('genre', $f['genre']);
        if (!empty($f['isbn']))   $q->where('isbn',  $f['isbn']);

        return $q->orderBy('title')->paginate($perPage)->withQueryString();
    }
}
