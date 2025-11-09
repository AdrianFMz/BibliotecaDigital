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
        $this->repo->approve($loanId, new \DateTimeImmutable($r->input('due_at')));
        return back()->with('ok','Préstamo aprobado');
    }
}
