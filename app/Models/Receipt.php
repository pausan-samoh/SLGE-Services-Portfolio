<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $table = 'aeris_receipts';
    protected $fillable = [
        'receipt_number', 'issued_by_exec_id', 'student_abroad_id',
        'recipient_name', 'amount', 'purpose', 'category', 'file_path', 'receipt_date',
    ];
    protected $casts = ['receipt_date' => 'date', 'amount' => 'decimal:2'];

    public function issuer()  { return $this->belongsTo(Executive::class, 'issued_by_exec_id'); }
    public function student() { return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID'); }
}
