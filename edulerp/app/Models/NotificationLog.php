<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $table = 'notifications_log';

    protected $fillable = [
        'type',
        'recipient_phone',
        'recipient_email',
        'recipient_user_id',
        'subject',
        'message',
        'status',
        'provider',
        'failure_reason'
    ];
}
