<?php
namespace App\Application\Books\DTOs;

class BookSearchDTO {
  public function __construct(
    public ?string $title=null,
    public ?string $author=null,
    public ?string $genre=null,
    public ?string $isbn=null,
    public int $perPage=12,
  ) {}
}
