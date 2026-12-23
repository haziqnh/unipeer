<?php
namespace App\Services\Otp;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function __construct(private OtpSender $sender) {}

    public function issue(User $user): bool
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        LoginOtp::where('user_id', $user->id)->where('used', false)->update(['used' => true]);
        LoginOtp::create([
            'user_id'    => $user->id,
            'otp_hash'   => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
        ]);

        return $this->sender->send($user->email, $code);
    }

    public function verify(User $user, string $code): bool
    {
        $otp = LoginOtp::where('user_id', $user->id)->where('used', false)->latest()->first();
        if (!$otp || $otp->expires_at->isPast() || $otp->attempts >= 5) {
            return false;
        }
        $otp->increment('attempts');
        if (!Hash::check($code, $otp->otp_hash)) {
            return false;
        }
        $otp->update(['used' => true]);
        return true;
    }
}