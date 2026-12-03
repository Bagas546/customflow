<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['custom_request_id', 'user_id', 'message', 'attachment_path'];

    public function customRequest()
    {
        return $this->belongsTo(CustomRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
