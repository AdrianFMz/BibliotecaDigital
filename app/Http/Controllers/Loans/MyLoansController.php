<?php

namespace App\Http\Controllers\Loans;

use App\Http\Controllers\Controller;
use App\Domain\Loans\Repositories\LoanRepository;
use Illuminate\Http\Request;

class MyLoansController extends Controller
{
    public function __construct(private LoanRepository $repo) {}

    public function index(Request $r){
        $list = $this->repo->forUser(auth()->id(), $r->integer('perPage')??12);
        return view('loans.my_loans', compact('list'));
    }

    public function store(Request $r){
        $r->validate(['book_id'=>['required','integer','exists:books,id']]);

        $userId = auth()->id();
        $bookId = (int) $r->book_id;

        // Evitar duplicados si ya hay un préstamo pendiente o activo de ese libro
        $yaExiste = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('user_id',$userId)
            ->where('book_id',$bookId)
            ->whereIn('status',['requested','approved'])
            ->exists();

        if ($yaExiste) {
            return back()->with('ok','Ya tienes este libro solicitado o prestado.');
        }

        $this->repo->createRequested($userId, $bookId);

        // (opcional) redirige a "Mis préstamos" con mensaje
        return redirect()->route('loans.mine')->with('ok','Solicitud enviada');
    }

    public function return(Request $r, int $loanId){
        $this->repo->markReturned($loanId);
        return back()->with('ok','Libro devuelto');
    }
}
