<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $table = 'aeris_complaints';

    protected $fillable = [
        'student_abroad_id',
        'exec_id',
        'category',
        'title',
        'description',
        'status',
        'admin_note',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID');
    }

    public function executive()
    {
        return $this->belongsTo(Executive::class, 'exec_id');
    }

    public function scopePending($q) { return $q->where('status', 'pending'); }
}
