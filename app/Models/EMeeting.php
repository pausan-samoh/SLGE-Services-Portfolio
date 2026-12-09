<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EMeeting extends Model
{
    protected $table = 'aeris_emeetings';

    protected $fillable = [
        'title', 'description', 'meeting_date', 'start_time', 'end_time',
        'location', 'agenda', 'minutes', 'created_by_exec_id',
    ];

    protected $casts = ['meeting_date' => 'date'];

    public function creator()
    {
        return $this->belongsTo(Executive::class, 'created_by_exec_id');
    }

    public function participants()
    {
        return $this->hasMany(EMeetingParticipant::class, 'meeting_id');
    }
}
