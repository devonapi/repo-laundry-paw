<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Kode di database => tulisan yang tampil di website
    public const LAUNDRY_STATUSES = [
        'received'  => 'Diterima',
        'washing'   => 'Dicuci',
        'drying'    => 'Dikeringkan',
        'ironing'   => 'Disetrika',
        'packing'   => 'Dikemas',
        'done'      => 'Selesai',
        'picked_up' => 'Sudah Diambil',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Belum Lunas',
        'paid'   => 'Lunas',
    ];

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

    protected function laundryStatusLabel(): Attribute
    {
        return Attribute::get(fn () => self::LAUNDRY_STATUSES[$this->laundry_status] ?? $this->laundry_status);
    }

    protected function paymentStatusLabel(): Attribute
    {
        return Attribute::get(fn () => self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status);
    }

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