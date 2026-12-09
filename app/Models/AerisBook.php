<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AerisBook extends Model
{
    protected $table = 'aeris_books';

    protected $fillable = [
        'title', 'author', 'isbn', 'category',
        'total_copies', 'available_copies', 'cover_image', 'barcode',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'book_id');
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class, 'book_id')->where('status', 'active');
    }
}
