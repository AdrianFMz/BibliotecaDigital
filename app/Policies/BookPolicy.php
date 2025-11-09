<?php

namespace App\Policies;

use App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin','librarian']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BookModel $bookModel): bool
    {
        return $user->hasAnyRole(['admin','librarian']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin','librarian']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BookModel $bookModel): bool
    {
        return $user->hasAnyRole(['admin','librarian']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BookModel $bookModel): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BookModel $bookModel): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BookModel $bookModel): bool
    {
        return false;
    }
}
