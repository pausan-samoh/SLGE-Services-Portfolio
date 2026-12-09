<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contactsus';
    protected $primaryKey = 'id';
    protected $fillable = [
        'title',
        'name',
        'position',
        'email',
        'image',
        'subject',
        'mobile',
    ];
}
