<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplyRequest extends Model
{
    protected $table = 'aeris_supply_requests';
    protected $fillable = [
        'supply_id', 'student_abroad_id', 'exec_id',
        'quantity_requested', 'status', 'purpose', 'request_date', 'return_date',
    ];

    protected $casts = ['return_date' => 'datetime'];

    public function supply()     { return $this->belongsTo(Supply::class, 'supply_id'); }
    public function student()    { return $this->belongsTo(Student::class, 'student_abroad_id', 'StudentID'); }
    public function executive()  { return $this->belongsTo(Executive::class, 'exec_id'); }
}
