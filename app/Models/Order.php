<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'customer_id', 'packer_id', 'total_amount', 'dp_amount',
        'shipping_cost', 'shipping_region', 'shipping_address', 'courier',
        'receipt_number', 'status', 'expires_at', 'shipped_at', 'completed_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function packer()
    {
        return $this->belongsTo(User::class, 'packer_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }
}
