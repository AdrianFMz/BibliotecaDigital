<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Domain\Books\Repositories\BookRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class BookApiController extends Controller
{
    public function __construct(private BookRepository $repo) {}

    public function index(Request $r): ResourceCollection
    {
        $filters = [
            'title'  => $r->string('title')->toString() ?: null,
            'author' => $r->string('author')->toString() ?: null,
            'genre'  => $r->string('genre')->toString() ?: null,
            'isbn'   => $r->string('isbn')->toString() ?: null,
        ];
        $perPage = $r->integer('perPage') ?? 12;

        $page = $this->repo->search($filters, $perPage);

        return new class($page) extends ResourceCollection {
            public function toArray($request)
            {
                return [
                    'data' => $this->collection->map(function ($b) {
                        return [
                            'id' => $b->id,
                            'isbn' => $b->isbn,
                            'title' => $b->title,
                            'author' => $b->author,
                            'genre' => $b->genre,
                            'publication_year' => $b->publication_year,
                            'cover_image' => $b->cover_image,
                            'available_copies' => $b->available_copies,
                            'total_copies' => $b->total_copies,
                        ];
                    }),
                    'meta' => [
                        'current_page' => $this->resource->currentPage(),
                        'per_page'     => $this->resource->perPage(),
                        'total'        => $this->resource->total(),
                        'last_page'    => $this->resource->lastPage(),
                    ],
                ];
            }
        };
    }
}
