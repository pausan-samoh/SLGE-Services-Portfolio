<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'room';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'name',
        'time_slot',
        'available',
    ];

    public function bookings()
    {
        return $this->hasMany(Book::class, 'room_id', 'id');
    }
}
