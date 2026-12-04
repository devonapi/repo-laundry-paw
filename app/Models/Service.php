<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'duration_hours', 'price_per_kg'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}