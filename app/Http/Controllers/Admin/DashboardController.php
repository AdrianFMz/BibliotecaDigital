<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel;

class DashboardController extends Controller
{
    public function index()
    {
        $booksCount      = \App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel::count();
        $loansTotal      = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::count();
        $loansRequested  = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('status','requested')->count();
        $loansApproved   = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('status','approved')->count();
        $loansReturned   = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('status','returned')->count();

        $recentLoans = \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::with(['user','book'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'booksCount','loansTotal','loansRequested','loansApproved','loansReturned','recentLoans'
        ));
    }

}
