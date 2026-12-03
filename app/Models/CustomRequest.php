<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomRequest extends Model
{
    protected $fillable = [
        'request_number', 'user_id', 'product_type', 'qty', 'description',
        'status', 'rejection_reason', 'consultation_fee', 'revision_limit', 'revision_fee',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function revisions()
    {
        return $this->hasMany(Revision::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function customProduct()
    {
        return $this->hasOne(CustomProduct::class);
    }
}
