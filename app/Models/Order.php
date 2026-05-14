<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'customer_id', 'driver_id', 'quantity_liters',
        'price_per_liter', 'total_amount', 'delivery_address', 'delivery_phone',
        'special_instructions', 'status', 'order_date', 'delivered_at',
        'cancellation_reason'
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(Str::random(8));
        });
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'assigned' => 'primary',
            'picked_up' => 'secondary',
            'out_for_delivery' => 'info',
            'delivered' => 'success',
            'cancelled' => 'danger',
        ];
        
        return $badges[$this->status] ?? 'secondary';
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed', 'assigned']);
    }
}
