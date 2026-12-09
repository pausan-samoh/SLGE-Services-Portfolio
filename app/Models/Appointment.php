<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'aeris_appointments';

    protected $fillable = [
        'lecturer_exec_id',
        'student_abroad_id',
        'appointment_day',
        'start_time',
        'end_time',
        'meeting_detail',
        'status',
    ];

    protected $casts = [
        'appointment_day' => 'date',
    ];

    public function lecturer()
    {
        return $this->belongsTo(Executive::class, 'lecturer_exec_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeForLecturer($query, $execId)
    {
        return $query->where('lecturer_exec_id', $execId);
    }
}
