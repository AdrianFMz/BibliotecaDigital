<?php

namespace App\Models\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookModel extends Model
{
    use HasFactory;

    protected $table = 'books';
    protected $fillable = [
      'title','author','genre','isbn','publication_year',
      'available_copies','cover_image','synopsis','file_url'
    ];


    /*
    protected static function newFactory()
    {
        return \Database\Factories\BookFactory::new();
    }

    */
}

