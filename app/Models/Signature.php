<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signature extends Model
{
    protected $table = 'aeris_signatures';
    protected $fillable = ['exec_id','signature_file','pin_hash'];
    protected $hidden   = ['pin_hash'];

    public function executive() { return $this->belongsTo(Executive::class, 'exec_id'); }
}
