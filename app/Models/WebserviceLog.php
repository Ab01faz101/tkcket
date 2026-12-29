<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebserviceLog extends Model
{
    protected $fillable = [
        'ticket_id',
        'attempt_number',
        'success',
        'response_code',
        'request_payload',
        'response_body',
        'error_message',
    ];

    protected $casts = [
        'success' => 'boolean',
        'request_payload' => 'array',
    ];
}
