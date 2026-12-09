<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use Notifiable;

    protected $table = 'student_abroad';
    protected $primaryKey = 'StudentID';
    public $timestamps = true;

    protected $fillable = [
        'studentcode',
        'citizenid',
        'firstname_th',
        'lastname_th',
        'firstname_en',
        'lastname_en',
        'prefix_th',
        'prefix_en',
        'facultyname_th',
        'facultyname_en',
        'programname_th',
        'programname_en',
        'mobile',
        'role',
        'otuser',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'citizenid',
    ];

    public function checkins()
    {
        return $this->hasMany(Checkin::class, 'student_id', 'studentcode');
    }

    public function otcheckins()
    {
        return $this->hasMany(OTCheckin::class, 'student_id', 'studentcode');
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'studentcode', 'studentcode');
    }

    public function evaluates()
    {
        return $this->hasMany(Evaluate::class, 'studentcode', 'studentcode');
    }

    public function bookings()
    {
        return $this->hasMany(Book::class, 'student_id', 'studentcode');
    }
}
