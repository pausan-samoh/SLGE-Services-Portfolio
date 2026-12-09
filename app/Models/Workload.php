<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workload extends Model
{
    protected $table = 'aeris_workloads';
    protected $fillable = ['exec_id','title','description','academic_year','semester','hours','category','status'];

    public function executive() { return $this->belongsTo(Executive::class, 'exec_id'); }
}
