<?php

namespace App\Models\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanModel extends Model
{
    use HasFactory;
    protected $table = 'loans';
    protected $fillable = ['user_id','book_id','status','loaned_at','due_at','returned_at'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'loaned_at'  => 'datetime',
        'due_at'     => 'datetime',
        'returned_at'=> 'datetime',
    ];

    public function user(){ return $this->belongsTo(\App\Models\User::class); }
    public function book(){ return $this->belongsTo(BookModel::class,'book_id'); }
}
