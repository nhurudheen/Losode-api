<?php

namespace App\Enum;

enum UtilityAction: string
{
    case GET = 'get';
    case POST = 'post';
    case PUT = 'put';
    case DELETE = 'delete';
}
