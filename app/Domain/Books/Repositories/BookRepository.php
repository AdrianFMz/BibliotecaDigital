<?php

namespace App\Domain\Books\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BookRepository
{
    public function search(array $filters, int $perPage = 12): LengthAwarePaginator;
}
