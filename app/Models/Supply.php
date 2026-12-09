<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    protected $table = 'aeris_supplies';
    protected $fillable = ['name', 'category', 'quantity', 'unit', 'description'];

    public function requests()
    {
        return $this->hasMany(SupplyRequest::class, 'supply_id');
    }
}
