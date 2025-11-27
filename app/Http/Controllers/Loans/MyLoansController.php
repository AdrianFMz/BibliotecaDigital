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

        app(\App\Domain\Loans\Repositories\LoanRepository::class)->createRequested($userId, $bookId);

        if ($r->wantsJson()) {
            return response()->json(['ok'=>true,'msg'=>'Solicitud enviada']);
        }
        return redirect()->route('loans.index.me')->with('ok','Solicitud enviada');

        $this->repo->createRequested($userId, $bookId);

        // (opcional) redirige a "Mis préstamos" con mensaje
        return redirect()->route('loans.index.me')->with('ok','Solicitud enviada');
    }

    public function return(Request $r, int $loanId){
        try{
            $this->repo->markReturned($loanId);
            if ($r->wantsJson()) {
                return response()->json(['ok'=>true,'id'=>$loanId,'returned_at'=>now()->format('Y-m-d')]);
            }
            return back()->with('ok','Libro devuelto');
        }catch(\Throwable $e){
            if ($r->wantsJson()) {
                return response()->json(['ok'=>false,'msg'=>$e->getMessage()], 422);
            }
            return back()->withErrors(['return'=>$e->getMessage()]);
        }
    }


    public function indexJson(\Illuminate\Http\Request $r)
    {
        $uid = $r->user()->id;

        $q = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::with('book')
            ->where('user_id',$uid)->latest();

        return response()->json([
            'items' => $q->limit(50)->get()->map(fn($l)=>[
                'id'=>$l->id,
                'book'=>$l->book?->title,
                'status'=>$l->status,
                'created_at'=>optional($l->created_at)->format('Y-m-d'),
                'loaned_at'=>optional($l->loaned_at)->format('Y-m-d'),
                'due_at'=>optional($l->due_at)->format('Y-m-d'),
                'returned_at'=>optional($l->returned_at)->format('Y-m-d'),
            ]),
        ]);
    }
}
