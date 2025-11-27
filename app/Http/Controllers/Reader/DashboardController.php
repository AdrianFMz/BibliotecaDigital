<?php

namespace App\Http\Controllers\Reader;

use App\Http\Controllers\Controller;

use App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel;
class DashboardController extends Controller
{
    public function index()
    {
        $uid = auth()->id();

        $myRequested = LoanModel::where('user_id',$uid)->where('status','requested')->count();
        $myApproved  = LoanModel::where('user_id',$uid)->where('status','approved')->count();
        $myReturned  = LoanModel::where('user_id',$uid)->where('status','returned')->count();

        $myRecent = LoanModel::with('book')
            ->where('user_id',$uid)
            ->latest()
            ->limit(10)
            ->get();

        return view('reader.dashboard', compact(
            'myRequested','myApproved','myReturned','myRecent'
        ));
    }
}
