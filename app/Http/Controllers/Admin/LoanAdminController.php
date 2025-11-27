<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Domain\Loans\Repositories\LoanRepository;
use App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel;
use Illuminate\Http\Request;

class LoanAdminController extends Controller
{
    public function __construct(private LoanRepository $repo) {}

    public function index(Request $r){
        $q = LoanModel::with(['user','book'])->orderByDesc('created_at');

        if($s=$r->string('status')->toString()){
        $q->where('status',$s);
        }

        $loans = $q->paginate($r->integer('perPage')??20)->withQueryString();
        return view('admin.loans.index', compact('loans'));
    }

    public function approve(Request $r, int $loanId){
        $r->validate(['due_at'=>['required','date']]);

        try {
            $this->repo->approve($loanId, new \DateTimeImmutable($r->input('due_at')));
            if ($r->wantsJson()) {
                return response()->json(['ok' => true, 'id' => $loanId]);
            }
            return back()->with('ok','Préstamo aprobado');
        } catch (\Throwable $e) {
            if ($r->wantsJson()) {
                return response()->json(['ok' => false, 'msg' => $e->getMessage()], 422);
        }
            return back()->withErrors(['approve' => $e->getMessage()]);
        }
    }

    public function forceReturn(int $loan)
    {
        try {
            $this->repo->markReturned($loan);

            return request()->wantsJson()
                ? response()->json(['ok'=>true,'returned_at'=>now()->format('Y-m-d')])
                : back()->with('ok','Devuelto');
        } catch (\Throwable $e) {
            return request()->wantsJson()
                ? response()->json(['ok'=>false,'msg'=>$e->getMessage()], 422)
                : back()->withErrors(['return'=>$e->getMessage()]);
        }
    }

    public function indexJson(\Illuminate\Http\Request $r)
    {
        $this->authorize('viewAny', \App\Infrastructure\Persistence\Eloquent\Models\LoanModel::class);

        $q = \App\Infrastructure\Persistence\Eloquent\Models\LoanModel::with(['user','book'])->latest();

        return response()->json([
            'items' => $q->limit(50)->get()->map(fn($l)=>[
                'id'=>$l->id,
                'user'=>$l->user?->email,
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
