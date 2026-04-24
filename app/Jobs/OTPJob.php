<?php

namespace App\Jobs;


use App\Models\General\Otp;
use App\Services\Shared\MessageService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class OTPJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use \Illuminate\Bus\Queueable;
    use SerializesModels;


    /**
     * Create a new job instance.
     */
    public function __construct(
        protected string $code,
        protected string $email,
        protected string $purpose,
        protected ?string $firstname = null,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $existingOtp = Otp::whereEmail($this->email)
            ->wherePurpose($this->purpose)
            ->where('expires_at', '>', now())
            ->orderByDesc('created_at')
            ->first();

        if ($existingOtp && $existingOtp->created_at->diffInMinutes(now()) < 2) {
            return;
        }
        $firstname = $this->firstname ?: extractUserNameFromEmail($this->email);
        MessageService::createOTPCode($this->code, $this->email, $this->purpose, $firstname);
    }
}
