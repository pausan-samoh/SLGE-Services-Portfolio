<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $table = 'aeris_exams';
    protected $fillable = ['title','description','created_by_exec_id','time_limit_minutes','is_active','start_at','end_at'];
    protected $casts = ['is_active'=>'boolean','start_at'=>'datetime','end_at'=>'datetime'];

    public function creator()     { return $this->belongsTo(Executive::class, 'created_by_exec_id'); }
    public function questions()   { return $this->hasMany(ExamQuestion::class, 'exam_id'); }
    public function submissions() { return $this->hasMany(ExamSubmission::class, 'exam_id'); }

    public function isAvailable(): bool
    {
        if (!$this->is_active) return false;
        $now = now();
        if ($this->start_at && $now->lt($this->start_at)) return false;
        if ($this->end_at   && $now->gt($this->end_at))   return false;
        return true;
    }
}
