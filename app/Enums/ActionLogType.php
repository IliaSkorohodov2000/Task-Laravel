<?php

namespace App\Enums;

enum ActionLogType: string
{
    case LOG = 'log';
    case STORE = 'store';
    case CHANGE = 'change';
    case DELETE = 'delete';
}
