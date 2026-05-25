<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'sender_name',
        'sender_email',
        'message',
        'ip_address',
        'is_read',
    ];
}
