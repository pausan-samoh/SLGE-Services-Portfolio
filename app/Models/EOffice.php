<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EOffice extends Model
{
    protected $table = 'aeris_eoffice';

    protected $fillable = [
        'title', 'description', 'file_path', 'file_name',
        'uploaded_by_exec_id', 'category', 'status',
    ];

    public function uploader()
    {
        return $this->belongsTo(Executive::class, 'uploaded_by_exec_id');
    }
}
