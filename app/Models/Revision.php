<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    protected $fillable = ['custom_request_id', 'description', 'status', 'fee'];

    public function customRequest()
    {
        return $this->belongsTo(CustomRequest::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
