<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;

use App\Domain\Books\Repositories\BookRepository; // interfaz

use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel; // model para show/edit binding
class BookCrudController extends Controller
{
    public function __construct(private BookRepository $repo) {}

    public function index(Request $request)
    {
        $filters = [
            'title'  => $request->string('title')->toString() ?: null,
            'author' => $request->string('author')->toString() ?: null,
            'genre'  => $request->string('genre')->toString() ?: null,
            'isbn'   => $request->string('isbn')->toString() ?: null,
        ];
        $perPage = $request->integer('perPage') ?? 12;

        $books = $this->repo->search($filters, $perPage);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(StoreBookRequest $request)
    {
        // Como tu repo no tiene "create" aún, usamos el modelo directamente aquí.
        BookModel::create($request->validated());
        return redirect()->route('admin.books.index')->with('ok','Libro creado');
    }

    public function edit(BookModel $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(UpdateBookRequest $request, BookModel $book)
    {
        $book->update($request->validated());
        return redirect()->route('admin.books.index')->with('ok','Libro actualizado');
    }

    public function destroy(BookModel $book)
    {
        $book->delete();
        return back()->with('ok','Libro eliminado');
    }
}
