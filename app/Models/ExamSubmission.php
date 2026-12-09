<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSubmission extends Model
{
    protected $table = 'aeris_exam_submissions';
    protected $fillable = ['exam_id','student_abroad_id','exec_id','score','total_points','submitted_at'];
    protected $casts = ['submitted_at' => 'datetime'];

    public function exam()    { return $this->belongsTo(Exam::class, 'exam_id'); }
    public function student() { return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID'); }
    public function executive(){ return $this->belongsTo(Executive::class, 'exec_id'); }
}
