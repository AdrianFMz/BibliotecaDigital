<?php
namespace App\Domain\Loans\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface LoanRepository {
  public function forUser(int $userId, int $perPage=12): LengthAwarePaginator;
  public function createRequested(int $userId, int $bookId): int;
  public function approve(int $loanId, \DateTimeInterface $due): void;
  public function markReturned(int $loanId): void;
}
