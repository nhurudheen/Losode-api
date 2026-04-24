<?php

namespace App\Support\Validation;

use App\Rules\EmailVerificationRule;
use App\Rules\ExtraExist;
use App\Rules\ExtraUnique;
use App\Rules\ProductQuantityValidation;

class RuleExt
{
    public static function extraUnique(string $table, array $conditions, ?string $column = null): ExtraUnique
    {
        return new ExtraUnique($table, $conditions, $column);
    }

    public static function extraExist(string $table, array $conditions, ?string $column = null): ExtraExist
    {
        return new ExtraExist($table, $conditions, $column);
    }

    public static function emailVerification(string $table, string $column, string $verificationColumn): EmailVerificationRule
    {
        return new EmailVerificationRule($table, $column, $verificationColumn);
    }

    public static function productValidation(int $productId): ProductQuantityValidation
    {
        return new ProductQuantityValidation($productId);
    }
}
