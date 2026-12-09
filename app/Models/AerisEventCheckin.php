<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AerisEventCheckin extends Model
{
    protected $table = 'aeris_event_checkins';

    protected $fillable = [
        'event_id', 'student_abroad_id', 'exec_id', 'checkin_time',
    ];

    public function event()
    {
        return $this->belongsTo(AerisEvent::class, 'event_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID');
    }

    public function executive()
    {
        return $this->belongsTo(Executive::class, 'exec_id');
    }
}
