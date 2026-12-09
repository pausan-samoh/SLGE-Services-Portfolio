<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'book';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'room_id',
        'start_time',
        'end_time',
        'date',
        'student_id',
        'full_name',
        'additional_requests',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id', 'id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'studentcode');
    }
}
