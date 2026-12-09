<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EMeetingParticipant extends Model
{
    protected $table = 'aeris_emeeting_participants';

    protected $fillable = ['meeting_id', 'exec_id', 'status', 'reason', 'responded_at'];

    protected $casts = ['responded_at' => 'datetime'];

    public function meeting()
    {
        return $this->belongsTo(EMeeting::class, 'meeting_id');
    }

    public function executive()
    {
        return $this->belongsTo(Executive::class, 'exec_id');
    }
}
