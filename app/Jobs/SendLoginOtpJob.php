<?php

namespace App\Jobs;

use App\Services\Otp\OtpSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class SendLoginOtpJob implements ShouldQueue, ShouldBeEncrypted
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $userId,
        public string $email,
        public string $code,
    ) {}

    public function backoff(): array
    {
        return [3, 10];
    }

    public function handle(OtpSender $sender): void
    {
        if (! $sender->send($this->email, $this->code)) {
            throw new RuntimeException('OTP email could not be sent.');
        }

        Cache::forget(self::failedKey($this->userId));
    }

    public function failed(?\Throwable $e): void
    {
        Cache::put(self::failedKey($this->userId), true, now()->addMinutes(10));
    }

    public static function failedKey(int $userId): string
    {
        return "otp_send_failed:{$userId}";
    }
}
