<?php

namespace App\Services\Otp;

use Illuminate\Support\Facades\Http;

class EmailOtpSender implements OtpSender
{
    public function send(string $to, string $code): bool
    {
        try {
            $response = Http::withHeaders(['x-api-key' => config('services.gateway.key')])
                ->timeout(15)
                ->post(config('services.gateway.url') . '/send-otp', [
                    'email' => $to,
                    'otp'   => $code,
                ]);

            return $response->successful() && $response->json('sent') === true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }
}