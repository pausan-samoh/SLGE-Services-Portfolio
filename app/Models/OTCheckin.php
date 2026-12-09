<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OTActivity;

class OTCheckin extends Model
{
    protected $table = 'otcheckin';
    protected $primaryKey = 'id';
    protected $fillable = [
        'student_id',
        'prefix_en',
        'firstname_en',
        'lastname_en',
        'activity_id',
        'checked_in_at',
        'status',
    ];

    public function otactivity()
    {
        return $this->belongsTo(OTActivity::class, 'activity_id');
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
}
