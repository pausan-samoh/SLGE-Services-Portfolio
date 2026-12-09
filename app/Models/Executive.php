<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Executive extends Authenticatable
{
    use Notifiable;

    protected $table = 'slge_executives';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_code',
        'prefix',
        'name',
        'lastname',
        'username',
        'password',
        'role',
        'department_faculty',
        'profile_picture',
        'status',
    ];

    protected $hidden = ['password'];

    protected $casts = ['status' => 'string', 'role' => 'string'];

    // ── Role helpers ─────────────────────────────────────────────────────
    public function isSuperAdmin(): bool { return $this->role === 'superadmin'; }
    public function isAdmin(): bool      { return in_array($this->role, ['superadmin', 'admin']); }
    public function isLecturer(): bool   { return $this->role === 'lecturer'; }
    public function isStaff(): bool      { return $this->role === 'staff'; }

    /** True for anyone who is not a plain student */
    public function isAerisStaff(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'lecturer', 'staff']);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->prefix} {$this->name} {$this->lastname}");
    }

    // ── Relationships ────────────────────────────────────────────────────
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'lecturer_exec_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'exec_id');
    }

    public function organizedEvents()
    {
        return $this->hasMany(AerisEvent::class, 'organizer_exec_id');
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'exec_id');
    }

    public function createdMeetings()
    {
        return $this->hasMany(EMeeting::class, 'created_by_exec_id');
    }

    public function meetingParticipations()
    {
        return $this->hasMany(EMeetingParticipant::class, 'exec_id');
    }

    public function eofficeDocuments()
    {
        return $this->hasMany(EOffice::class, 'uploaded_by_exec_id');
    }

    public function supplyRequests()
    {
        return $this->hasMany(SupplyRequest::class, 'exec_id');
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class, 'issued_by_exec_id');
    }

    public function workloads()
    {
        return $this->hasMany(Workload::class, 'exec_id');
    }

    public function signature()
    {
        return $this->hasOne(Signature::class, 'exec_id');
    }
}
