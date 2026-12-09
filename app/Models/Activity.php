<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Checkin;

class Activity extends Model
{
    protected $table = 'activities';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'description',
        'start_time',
        'end_time',
        'gratitude_points',
        'discipline_points',
        'volunteer_points',
        'leadership_points',
        'patriotism_points',
        'is_active'
    ];

    public function checkins()
    {
        return $this->hasMany(Checkin::class, 'activity_id', 'id');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'activity_id', 'id');
    }

    public function evaluate()
    {
        return $this->hasMany(Checkin::class, 'activity_id', 'id');
    }
}
