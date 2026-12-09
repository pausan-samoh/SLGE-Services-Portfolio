<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    protected $table = 'aeris_short_urls';
    protected $fillable = ['slug','target_url','created_by_exec_id','click_count'];

    public function creator() { return $this->belongsTo(Executive::class, 'created_by_exec_id'); }
}
