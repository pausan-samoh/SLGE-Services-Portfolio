<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OTActivity extends Model
{
    protected $table = 'otactivities';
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

    public function otcheckins()
    {
        return $this->hasMany(OTCheckin::class, 'activity_id', 'id');
    }
}
