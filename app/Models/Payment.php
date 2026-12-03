<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id', 'order_id', 'custom_request_id', 'revision_id', 'purpose',
        'midtrans_order_id', 'payment_type', 'amount', 'status', 'snap_token',
        'paid_at', 'refunded_at', 'refund_note',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customRequest()
    {
        return $this->belongsTo(CustomRequest::class);
    }

    public function revision()
    {
        return $this->belongsTo(Revision::class);
    }
}
