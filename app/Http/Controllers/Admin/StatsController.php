<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StatsController extends Controller
{
    public function index(Request $r)
    {
        $status   = $r->string('status')->toString() ?: null; // requested|approved|returned
        $dateFrom = $r->date('date_from'); // \Illuminate\Support\Carbon|null
        $dateTo   = $r->date('date_to');

        $q = LoanModel::query()->with(['user','book']);
        if ($status)   $q->where('status',$status);
        if ($dateFrom) $q->whereDate('created_at','>=',$dateFrom->format('Y-m-d'));
        if ($dateTo)   $q->whereDate('created_at','<=',$dateTo->format('Y-m-d'));

        $total     = (clone $q)->count();
        $requested = (clone $q)->where('status','requested')->count();
        $approved  = (clone $q)->where('status','approved')->count();
        $returned  = (clone $q)->where('status','returned')->count();
        $overdue   = (clone $q)->where('status','approved')
                               ->whereNotNull('due_at')->whereNull('returned_at')
                               ->where('due_at','<',now())->count();

        $topBooks = (clone $q)->selectRaw('book_id, COUNT(*) as total')
                              ->groupBy('book_id')->orderByDesc('total')
                              ->with('book')->limit(5)->get();

        $topReaders = (clone $q)->selectRaw('user_id, COUNT(*) as total')
                                ->groupBy('user_id')->orderByDesc('total')
                                ->with('user')->limit(5)->get();

        $loans = $q->latest()->paginate(15)->withQueryString();

        return view('admin.stats.index', compact(
            'status','dateFrom','dateTo',
            'total','requested','approved','returned','overdue',
            'topBooks','topReaders','loans'
        ));
    }

    public function export(Request $r): StreamedResponse
    {
        $status   = $r->string('status')->toString() ?: null;
        $dateFrom = $r->date('date_from');
        $dateTo   = $r->date('date_to');

        $q = LoanModel::query()->with(['user','book']);
        if ($status)   $q->where('status',$status);
        if ($dateFrom) $q->whereDate('created_at','>=',$dateFrom->format('Y-m-d'));
        if ($dateTo)   $q->whereDate('created_at','<=',$dateTo->format('Y-m-d'));

        $filename = 'prestamos_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Usuario','Libro','Estado','Solicitado','Prestado','Vence','Devuelto']);
            $q->orderBy('id')->chunk(500, function($chunk) use ($out) {
                foreach ($chunk as $l) {
                    fputcsv($out, [
                        $l->id,
                        $l->user?->email,
                        $l->book?->title,
                        $l->status,
                        optional($l->created_at)->format('Y-m-d'),
                        optional($l->loaned_at)->format('Y-m-d'),
                        optional($l->due_at)->format('Y-m-d'),
                        optional($l->returned_at)->format('Y-m-d'),
                    ]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
