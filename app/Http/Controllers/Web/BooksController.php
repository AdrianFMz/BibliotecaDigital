<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Application\Books\DTOs\BookSearchDTO;
use App\Application\Books\UseCases\SearchBooks;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel;

class BooksController extends Controller
{
    public function index(Request $req) { 
        $q = BookModel::query();

        if ($t = trim((string) $req->input('title')))  $q->where('title',  'like', "%{$t}%");
        if ($a = trim((string) $req->input('author'))) $q->where('author', 'like', "%{$a}%");
        if ($g = trim((string) $req->input('genre')))  $q->where('genre',  'like', "%{$g}%");
        if ($i = trim((string) $req->input('isbn')))   $q->where('isbn',   'like', "%{$i}%");

        $perPage = max(1, (int) $req->input('perPage', 12));

        $books = $q->orderBy('title')
            ->paginate($perPage)
            ->withQueryString();

        return view('web.catalogo', compact('books'));
    }

    public function show(\Illuminate\Http\Request $req, int $book)
    {
        $b = \App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel::findOrFail($book);

        $approvedLoan = null;
        if ($req->user()) {
            $approvedLoan = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('user_id', $req->user()->id)
                ->where('book_id', $b->id)
                ->where('status','approved')
                ->latest()
                ->first();
        }

        return view('web.book-show', ['book'=>$b, 'approvedLoan'=>$approvedLoan]);
    }

    // (opcional) Verificación antes de permitir "Leer"
    public function read(\Illuminate\Http\Request $req, int $book)
    {
        $b = \App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel::findOrFail($book);

        $approved = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('user_id', $req->user()->id)
            ->where('book_id', $b->id)
            ->where('status','approved')
            ->exists();

        abort_unless($approved, 403, 'Necesitas un préstamo aprobado para leer.');

        return $b->file_url ? redirect()->away($b->file_url)
                            : back()->with('ok','No hay archivo de lectura configurado para este libro.');
    }
}
