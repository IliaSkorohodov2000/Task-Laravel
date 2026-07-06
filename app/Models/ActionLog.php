<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\ActionLogType;

class ActionLog extends Model
{
    protected $fillable = [
        'account_id',
        'service_id',
        'action',
        'service',
        'service_name',
        'host',
        'message',
        'result',
        'level',
        'type',
        'logs',
        'data',
        'user_id',
        'ip_address',
        'duration'
    ];

    protected $casts = [
        'type' => ActionLogType::class,
        'logs' => 'array',
        'data' => 'array',
    ];
}
