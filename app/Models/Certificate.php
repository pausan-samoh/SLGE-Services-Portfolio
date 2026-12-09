<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $table = 'certificate';
    protected $primaryKey = 'id';
    protected $fillable = [
        'student_id',
        'activity_id',
        'activity_description',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'studentcode');
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id', 'id');
    }

    public function checkins()
    {
        return $this->hasMany(Checkin::class, 'student_id', 'studentcode')
            ->where('activity_id', $this->activity_id);
    }
}
