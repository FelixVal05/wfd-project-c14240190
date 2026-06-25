<?php

namespace App\Http\Controllers\User;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class OtpController
{
    public static function send(int $userId, string $type, array $payload = []): string
    {
        // Invalidate old OTPs
        Otp::where('user_id', $userId)->where('type', $type)->update(['used' => true]);

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Otp::create([
            'user_id' => $userId,
            'code' => $code,
            'type' => $type,
            'payload' => json_encode($payload),
            'expires_at' => now()->addMinutes(5),
        ]);

        Mail::raw("Your OTP code: $code (valid 5 minutes)", function ($msg) use ($userId) {
            $msg->to(User::find($userId)->email)
                ->subject('Your OTP Code - Blokees');
        });

        return $code;
    }

    public static function verify(int $userId, string $type, string $code): ?Otp
    {
        $otp = Otp::where('user_id', $userId)
            ->where('type', $type)
            ->where('code', $code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($otp) {
            $otp->update(['used' => true]);
        }

        return $otp;
    }
}
