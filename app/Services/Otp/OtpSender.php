<?php
namespace App\Services\Otp;

interface OtpSender
{
    public function send(string $to, string $code): bool;
}