<?php

namespace App\Models\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Loans\Repositories\LoanRepository;
use App\Models\Infrastructure\Persistence\Eloquent\Models\{LoanModel, BookModel};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EloquentLoanRepository implements LoanRepository
{
    public function forUser(int $userId, int $perPage = 12): LengthAwarePaginator
    {
        return LoanModel::with('book')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createRequested(int $userId, int $bookId): int
    {
        return LoanModel::create([
            'user_id' => $userId,
            'book_id' => $bookId,
            'status'  => 'requested',
        ])->id;
    }

    public function approve(int $loanId, \DateTimeInterface $due): void
    {
        DB::transaction(function () use ($loanId, $due) {
            $loan = LoanModel::lockForUpdate()->findOrFail($loanId);
            if ($loan->status !== 'requested') {
                return;
            }

            $book = BookModel::lockForUpdate()->findOrFail($loan->book_id);
            if ($book->available_copies <= 0) {
                throw new \RuntimeException('No hay copias disponibles');
            }

            $book->decrement('available_copies');

            $loan->update([
                'status'    => 'approved',
                'loaned_at' => now(),
                'due_at'    => $due,
            ]);
        });
    }

    public function markReturned(int $loanId): void
    {
        DB::transaction(function () use ($loanId) {
            $loan = LoanModel::lockForUpdate()->findOrFail($loanId);
            if ($loan->status !== 'approved') {
                return;
            }

            $book = BookModel::lockForUpdate()->findOrFail($loan->book_id);
            $book->increment('available_copies');

            $loan->update([
                'status'      => 'returned',
                'returned_at' => now(),
            ]);
        });
    }
}
