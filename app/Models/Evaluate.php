<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Activity;
use App\Models\Student;

class Evaluate extends Model
{
    protected $table = 'evaluate';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'studentcode',
        'activity_id',
        'rating1',
        'rating2',
        'rating3',
        'rating4',
        'rating5',
        'rating6',
        'rating7',
        'rating8',
        'comment1',
        'comment2',
        'comment3',
        'status',
        'created_at',
        'updated_at',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentcode', 'studentcode');
    }
}
