<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomProduct extends Model
{
    protected $fillable = [
        'custom_request_id', 'final_price', 'physical_specs',
        'approved_attachment_id', 'approved_at',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function customRequest()
    {
        return $this->belongsTo(CustomRequest::class);
    }

    public function approvedAttachment()
    {
        return $this->belongsTo(Attachment::class, 'approved_attachment_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
