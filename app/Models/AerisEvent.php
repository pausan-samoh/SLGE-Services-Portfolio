<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AerisEvent extends Model
{
    protected $table = 'aeris_events';

    protected $fillable = [
        'title', 'description', 'event_date', 'start_time', 'end_time',
        'location', 'organizer_exec_id', 'qr_code',
    ];

    protected $casts = ['event_date' => 'date'];

    public function organizer()
    {
        return $this->belongsTo(Executive::class, 'organizer_exec_id');
    }

    public function checkins()
    {
        return $this->hasMany(AerisEventCheckin::class, 'event_id');
    }
}
