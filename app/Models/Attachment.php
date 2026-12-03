<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['custom_request_id', 'file_path', 'uploaded_by', 'type'];

    public function customRequest()
    {
        return $this->belongsTo(CustomRequest::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
