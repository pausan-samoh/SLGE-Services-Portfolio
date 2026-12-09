<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $table = 'aeris_borrowings';

    protected $fillable = [
        'student_abroad_id', 'exec_id', 'book_id',
        'borrow_date', 'due_date', 'return_date', 'status',
    ];

    protected $casts = ['due_date' => 'date', 'return_date' => 'datetime'];

    public function book()
    {
        return $this->belongsTo(AerisBook::class, 'book_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID');
    }

    public function executive()
    {
        return $this->belongsTo(Executive::class, 'exec_id');
    }

    public function isOverdue(): bool
    {
        return $this->status === 'active' && $this->due_date->isPast();
    }
}
