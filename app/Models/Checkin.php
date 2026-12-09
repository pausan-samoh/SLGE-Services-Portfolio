<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Activity;

class Checkin extends Model
{
    protected $primaryKey = 'id';
    protected $fillable = [
        'student_id',
        'prefix_en',
        'firstname_en',
        'lastname_en',
        'activity_id',
        'form_id',
        'evaluation_id',
        'checked_in_at',
        'status',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'studentcode');
    }

    public function certificate()
    {
        return $this->belongsTo(Certificate::class, 'student_id', 'student_id')
            ->where('activity_id', $this->activity_id);
    }

    public function form()
    {
        return $this->hasOne(Form::class, 'student_id', 'student_id')
            ->where('activity_id', $this->activity_id);
    }
}
