<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Domain\Books\Repositories\BookRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;

class BookApiController extends Controller
{
    public function __construct(private BookRepository $repo) {}

    public function index(Request $r)
        {
            $q = BookModel::query();

            if ($t = trim((string) $r->input('title')))  $q->where('title',  'like', "%{$t}%");
            if ($a = trim((string) $r->input('author'))) $q->where('author', 'like', "%{$a}%");
            if ($g = trim((string) $r->input('genre')))  $q->where('genre',  'like', "%{$g}%");
            if ($i = trim((string) $r->input('isbn')))   $q->where('isbn',   'like', "%{$i}%");

            $perPage = max(1, (int) $r->input('perPage', 12));
            $page    = max(1, (int) $r->input('page', 1));

            $p = $q->orderBy('title')->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'data' => $p->items(), // id, title, author, genre, publication_year, isbn, available_copies, cover_image, ...
                'meta' => [
                    'current_page' => $p->currentPage(),
                    'last_page'    => $p->lastPage(),
                    'per_page'     => $p->perPage(),
                    'total'        => $p->total(),
                ],
            ]);
        }
}
