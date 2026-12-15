<?php

namespace App\Services;

use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public function sendForPhone(string $rawPhone, string $ip): array
    {
        $phone = User::normalizePhone($rawPhone);

        if (! $phone || ! preg_match('/^0\d{8,9}$/', $phone)) {
            throw ValidationException::withMessages([
                'phone' => 'กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง (เช่น 0812345678)',
            ]);
        }

        $cooldownKey = "otp-cooldown:{$phone}";
        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            $seconds = RateLimiter::availableIn($cooldownKey);
            throw ValidationException::withMessages([
                'phone' => "กรุณารอ {$seconds} วินาทีก่อนขอรหัส OTP ใหม่อีกครั้ง",
            ]);
        }

        $burstKey = "otp-burst:{$phone}|{$ip}";
        if (RateLimiter::tooManyAttempts($burstKey, 5)) {
            $seconds = RateLimiter::availableIn($burstKey);
            throw ValidationException::withMessages([
                'phone' => "ขอรหัส OTP บ่อยเกินไป กรุณาลองใหม่ใน {$seconds} วินาที",
            ]);
        }

        $user = User::where('phone', $phone)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => 'ไม่พบบัญชีผู้ใช้งานที่ลงทะเบียนด้วยเบอร์โทรศัพท์นี้',
            ]);
        }

        if (! $user->canAccessSystem()) {
            throw ValidationException::withMessages([
                'phone' => 'บัญชีนี้ หรือโรงเรียน/สาขาที่สังกัด ถูกปิดการใช้งาน กรุณาติดต่อผู้ดูแล',
            ]);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $refCode = Str::upper(Str::random(4));
        $ttlMinutes = max(1, (int) config('checkbefore.otp.ttl_minutes', 5));
        $resendSeconds = max(15, (int) config('checkbefore.otp.resend_seconds', 60));

        $this->dispatchSms($phone, $code, $refCode, $ttlMinutes);

        PasswordResetOtp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $otp = PasswordResetOtp::create([
            'user_id' => $user->id,
            'phone' => $phone,
            'ref_code' => $refCode,
            'otp_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($ttlMinutes),
        ]);

        RateLimiter::hit($cooldownKey, $resendSeconds);
        RateLimiter::hit($burstKey, 900);

        return [
            'otp' => $otp,
            'debug_code' => $this->shouldExposeDebugCode() ? $code : null,
            'resend_seconds' => $resendSeconds,
        ];
    }

    public function verify(int $otpId, string $code): PasswordResetOtp
    {
        $otp = PasswordResetOtp::with('user')->find($otpId);

        if (! $otp || $otp->isUsed()) {
            throw ValidationException::withMessages([
                'otpCode' => 'รหัส OTP นี้ไม่สามารถใช้งานได้แล้ว กรุณาขอรหัสใหม่',
            ]);
        }

        if ($otp->isExpired()) {
            throw ValidationException::withMessages([
                'otpCode' => 'รหัส OTP หมดอายุแล้ว กรุณากดส่งรหัสใหม่อีกครั้ง',
            ]);
        }

        $maxAttempts = (int) config('checkbefore.otp.max_attempts', 5);
        if ($otp->attempts >= $maxAttempts) {
            $otp->update(['used_at' => now()]);
            throw ValidationException::withMessages([
                'otpCode' => 'กรอกรหัส OTP ผิดเกินจำนวนครั้งที่กำหนด กรุณาขอรหัสใหม่',
            ]);
        }

        $cleanCode = preg_replace('/\D+/', '', $code);
        if (! Hash::check($cleanCode, $otp->otp_hash)) {
            $otp->increment('attempts');
            $remaining = max(0, $maxAttempts - $otp->attempts);

            if ($remaining === 0) {
                $otp->update(['used_at' => now()]);
                throw ValidationException::withMessages([
                    'otpCode' => 'กรอกรหัส OTP ผิดเกินจำนวนครั้งที่กำหนด กรุณาขอรหัสใหม่',
                ]);
            }

            throw ValidationException::withMessages([
                'otpCode' => "รหัส OTP ไม่ถูกต้อง (ลองได้อีก {$remaining} ครั้ง)",
            ]);
        }

        $otp->update(['verified_at' => now()]);

        return $otp;
    }

    public function resetPassword(int $otpId, string $newPassword): User
    {
        return DB::transaction(function () use ($otpId, $newPassword) {
            $otp = PasswordResetOtp::with('user')->lockForUpdate()->find($otpId);

            if (! $otp || $otp->isUsed() || ! $otp->isVerified() || $otp->isExpired()) {
                throw ValidationException::withMessages([
                    'password' => 'สิทธิ์การเปลี่ยนรหัสผ่านหมดอายุแล้ว กรุณาขอรหัส OTP ใหม่',
                ]);
            }

            $user = $otp->user;
            if (! $user || ! $user->canAccessSystem()) {
                throw ValidationException::withMessages([
                    'password' => 'บัญชีนี้ หรือโรงเรียน/สาขาที่สังกัด ถูกปิดการใช้งาน กรุณาติดต่อผู้ดูแล',
                ]);
            }

            $user->forceFill([
                'password' => Hash::make($newPassword),
                'remember_token' => Str::random(60),
            ])->save();

            $otp->update(['used_at' => now()]);

            return $user;
        });
    }

    public static function maskPhone(string $phone): string
    {
        if (strlen($phone) < 7) {
            return $phone;
        }

        return substr($phone, 0, 3).'-xxx-'.substr($phone, -4);
    }

    protected function dispatchSms(string $phone, string $code, string $refCode, int $ttlMinutes): void
    {
        $message = "Check Before OTP: {$code} (Ref:{$refCode}) หมดอายุใน {$ttlMinutes} นาที";
        $driver = config('checkbefore.otp.driver', 'log');

        if ($driver === 'thaibulksms') {
            $this->sendViaThaiBulkSms($phone, $message);

            return;
        }

        if ($driver === 'webhook') {
            $this->sendViaWebhook($phone, $code, $refCode, $message);

            return;
        }

        Log::info('[OTP SMS]', [
            'phone' => $phone,
            'otp' => $code,
            'ref_code' => $refCode,
            'message' => $message,
        ]);
    }

    protected function sendViaThaiBulkSms(string $phone, string $message): void
    {
        $endpoint = (string) config('checkbefore.otp.thaibulksms.endpoint', 'https://api-v2.thaibulksms.com/sms');
        $apiKey = (string) config('checkbefore.otp.thaibulksms.api_key');
        $apiSecret = (string) config('checkbefore.otp.thaibulksms.api_secret');
        $sender = (string) config('checkbefore.otp.thaibulksms.sender', 'Demo');
        $force = (string) config('checkbefore.otp.thaibulksms.force', 'standard');

        if ($apiKey === '' || $apiSecret === '') {
            Log::error('ThaiBulkSMS credentials are missing');

            throw ValidationException::withMessages([
                'phone' => 'ยังไม่ได้ตั้งค่า THAIBULKSMS_API_KEY หรือ THAIBULKSMS_API_SECRET ในไฟล์ .env',
            ]);
        }

        try {
            $response = Http::timeout(10)
                ->asForm()
                ->acceptJson()
                ->withBasicAuth($apiKey, $apiSecret)
                ->post($endpoint, [
                    'msisdn' => $phone,
                    'message' => $message,
                    'sender' => $sender,
                    'force' => $force,
                ]);
        } catch (ConnectionException $e) {
            Log::error('Failed to connect to ThaiBulkSMS', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'phone' => 'ไม่สามารถเชื่อมต่อบริการส่ง SMS ได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง',
            ]);
        }

        if (! $response->successful()) {
            Log::error('ThaiBulkSMS rejected SMS request', [
                'phone' => $phone,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            $errorMessage = $response->status() === 401
                ? 'ตั้งค่า ThaiBulkSMS API Key หรือ Secret ไม่ถูกต้อง'
                : 'ไม่สามารถส่ง SMS ได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง';

            throw ValidationException::withMessages([
                'phone' => $errorMessage,
            ]);
        }
    }

    protected function sendViaWebhook(string $phone, string $code, string $refCode, string $message): void
    {
        $webhookUrl = (string) config('checkbefore.otp.webhook_url');
        if ($webhookUrl === '') {
            Log::error('OTP webhook URL is missing');

            throw ValidationException::withMessages([
                'phone' => 'ยังไม่ได้ตั้งค่า OTP_SMS_WEBHOOK_URL ในไฟล์ .env',
            ]);
        }

        try {
            $request = Http::timeout(10);
            if (filled(config('checkbefore.otp.webhook_token'))) {
                $request = $request->withToken(config('checkbefore.otp.webhook_token'));
            }

            $response = $request->post($webhookUrl, [
                'sender' => config('checkbefore.otp.sender', 'CheckBefore'),
                'to' => $phone,
                'message' => $message,
                'otp' => $code,
                'ref_code' => $refCode,
            ]);
        } catch (ConnectionException $e) {
            Log::error('Failed to connect to OTP SMS webhook', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'phone' => 'ไม่สามารถเชื่อมต่อบริการส่ง SMS ได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง',
            ]);
        }

        if (! $response->successful()) {
            Log::error('Failed to send OTP SMS via webhook', [
                'phone' => $phone,
                'status' => $response->status(),
            ]);

            throw ValidationException::withMessages([
                'phone' => 'ไม่สามารถส่ง SMS ได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง',
            ]);
        }
    }

    protected function shouldExposeDebugCode(): bool
    {
        return config('app.debug') && config('checkbefore.otp.driver', 'log') === 'log';
    }
}
