<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    protected $table = 'aeris_exam_questions';
    protected $fillable = ['exam_id','question','choice_a','choice_b','choice_c','choice_d','correct_answer','points'];

    public function exam() { return $this->belongsTo(Exam::class, 'exam_id'); }
}
