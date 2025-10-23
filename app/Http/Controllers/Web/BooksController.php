<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Application\Books\DTOs\BookSearchDTO;
use App\Application\Books\UseCases\SearchBooks;

class BooksController extends Controller
{
    public function index(Request $req, SearchBooks $useCase)
    {
        $dto = new BookSearchDTO(
      title:  $req->string('title')->toString() ?: null,
      author: $req->string('author')->toString() ?: null,
      genre:  $req->string('genre')->toString() ?: null,
      isbn:   $req->string('isbn')->toString() ?: null,
      perPage: $req->integer('perPage') ?? 12,
    );

    $books = $useCase($dto);
    return view('web.catalogo', compact('books'));
    }
}
