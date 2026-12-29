<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const LAUNDRY_STATUSES = [
        'received'  => 'Diterima',
        'washing'   => 'Dicuci',
        'drying'    => 'Dikeringkan',
        'ironing'   => 'Disetrika',
        'packing'   => 'Dikemas',
        'done'      => 'Selesai',
        'picked_up' => 'Sudah Diambil',
    ];

    public const LAUNDRY_STATUS_ORDER = [
        'received'  => 0,
        'washing'   => 1,
        'drying'    => 2,
        'ironing'   => 3,
        'packing'   => 4,
        'done'      => 5,
        'picked_up' => 6,
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Belum Lunas',
        'paid'   => 'Lunas',
    ];

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'staff_id',
        'staff_name',
        'service_id',
        'weight_kg',
        'total_price',
        'laundry_status',
        'payment_status',
        'order_date',
    ];

    protected $casts = [
        'weight_kg'   => 'decimal:2',
        'total_price' => 'decimal:2',
        'order_date'  => 'date',
    ];

    protected function laundryStatusLabel(): Attribute
    {
        return Attribute::get(fn () => self::LAUNDRY_STATUSES[$this->laundry_status] ?? $this->laundry_status);
    }

    protected function paymentStatusLabel(): Attribute
    {
        return Attribute::get(fn () => self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status);
    }

    protected function staffDisplayName(): Attribute
    {
        return Attribute::get(function () {
            $customName = trim((string) ($this->attributes['staff_name'] ?? ''));

            if ($customName !== '') {
                return $customName;
            }

            return $this->staff?->name ?? '-';
        });
    }

    public function serviceBadgeClasses(): array
    {
        $name = strtolower($this->service?->name ?? '');

        if (str_contains($name, 'super')) {
            return [
                'tailwind'  => 'bg-rose-100 text-rose-800 border border-rose-300',
                'bootstrap' => 'bg-danger text-white',
            ];
        }

        if (str_contains($name, 'express')) {
            return [
                'tailwind'  => 'bg-amber-100 text-amber-800 border border-amber-300',
                'bootstrap' => 'bg-warning text-dark',
            ];
        }

        return [
            'tailwind'  => 'bg-sky-100 text-sky-800 border border-sky-300',
            'bootstrap' => 'bg-info text-dark',
        ];
    }

    public function dueAt(): ?Carbon
    {
        if (! $this->order_date) {
            return null;
        }

        $hours = (int) ($this->service?->duration_hours ?? 48);

        return Carbon::parse($this->order_date)->startOfDay()->addHours(max(1,$hours));
    }

    public function isOverdue(): bool
    {
        if (in_array($this->laundry_status, ['done', 'picked_up'], true)) {
            return false;
        }

        $dueAt =$this->dueAt();

        return $dueAt ? now()->greaterThan($dueAt) : false;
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