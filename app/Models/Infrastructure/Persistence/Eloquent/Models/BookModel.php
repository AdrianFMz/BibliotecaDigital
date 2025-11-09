<?php

namespace App\Models\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookModel extends Model
{
    use HasFactory;

    protected $table = 'books';
    protected $fillable = [
      'isbn','title','author','genre','publication_year','publisher',
      'pages','cover_image','description','available_copies','total_copies'
    ];


    /*
    protected static function newFactory()
    {
        return \Database\Factories\BookFactory::new();
    }

    */
}

