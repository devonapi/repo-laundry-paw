<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_id',
        'staff_id',
        'service_id',
        'weight_kg',
        'total_price',
        'laundry_status',
        'payment_status',
        'order_date',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'total_price' => 'decimal:2',
        'order_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}