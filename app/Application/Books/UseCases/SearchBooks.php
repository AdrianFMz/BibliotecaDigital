<?php
namespace App\Application\Books\UseCases;

use App\Application\Books\DTOs\BookSearchDTO;
use App\Domain\Books\Repositories\BookRepository;

class SearchBooks {
  public function __construct(private BookRepository $repo) {}
  public function __invoke(BookSearchDTO $dto) {
    return $this->repo->search([
      'title'=>$dto->title,
      'author'=>$dto->author,
      'genre'=>$dto->genre,
      'isbn'=>$dto->isbn,
    ], $dto->perPage);
  }
}
