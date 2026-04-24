<?php

namespace App\Rules;

use App\Enum\OtpPurpose;
use App\Exceptions\CustomException;
use App\Helpers\EncryptionHelper;
use App\Jobs\OTPJob;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Translation\PotentiallyTranslatedString;
use Random\RandomException;

class EmailVerificationRule implements ValidationRule
{
    protected string $table;
    protected string $column;
    protected string $verificationColumn;


    public function __construct(string $table, string $column, string $verificationColumn)
    {
        $this->table = $table;
        $this->column = $column;
        $this->verificationColumn = $verificationColumn;
    }

    /**
     * Run the validation rule.
     *
     * @param Closure(string, ?string=): PotentiallyTranslatedString $fail
     * @throws CustomException|RandomException
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = DB::table($this->table)->where($this->column, $value)->first();
        if (!$user) {
            return;
        }
        if (!$user->{$this->verificationColumn}) {
            $otpCode = generateRandomNumber(6);
            OTPJob::dispatch($otpCode, $user->email, OtpPurpose::EMAIL_VERIFICATION->value, $user->firstname);
            throw new CustomException(
                message: 'Account is yet to be verified, New OTP has been sent to your email to verify your account.',
                code: 403,
                data: ['token'=>EncryptionHelper::secureString(['email' => $user->email, 'otp' => $otpCode])]
            );
        }
        $fail('Email address already exist, Kindly choose another email address.');
    }
}
