<?php

namespace App\Enum;

enum OtpPurpose:string
{
    case RESET_PASSWORD = 'PASSWORD RESET';
    case EMAIL_VERIFICATION = 'EMAIL VERIFICATION';


    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
