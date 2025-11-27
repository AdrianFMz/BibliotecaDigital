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
        $data = $request->validated();

        // Compat: si el form manda 'description', lo mapeamos a 'synopsis'
        if (!isset($data['synopsis']) && !empty($data['description'])) {
            $data['synopsis'] = $data['description'];
        }
        unset($data['description']); // no existe en DB

        BookModel::create($data);

        return redirect()
            ->route('admin.books.index')
            ->with('ok','Libro creado');
    }

    public function edit(BookModel $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(UpdateBookRequest $request, BookModel $book)
    {
         $data = $request->validated();

        if (!isset($data['synopsis']) && !empty($data['description'])) {
            $data['synopsis'] = $data['description'];
        }
        unset($data['description']);

        $book->update($data);

        return redirect()
            ->route('admin.books.index')
            ->with('ok','Libro actualizado');
    }

    public function destroy(BookModel $book)
    {
        $book->delete();
        return back()->with('ok','Libro eliminado');
    }
}
