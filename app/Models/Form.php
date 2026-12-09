<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $table = 'form';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'username',
        'activity_id',
        'student_code',
        'mobile',
        'answer',
    ];

    public function checkin()
    {
        return $this->hasOne(Checkin::class, 'form_id', 'id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_code', 'studentcode');
    }
}
