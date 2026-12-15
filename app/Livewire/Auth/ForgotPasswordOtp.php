<?php

namespace App\Livewire\Auth;

use App\Services\OtpService;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ForgotPasswordOtp extends Component
{
    #[Locked]
    public int $step = 1;
    public string $phone = '';
    #[Locked]
    public string $maskedPhone = '';
    public string $otpCode = '';
    #[Locked]
    public string $refCode = '';
    #[Locked]
    public ?int $otpId = null;
    #[Locked]
    public ?string $debugOtp = null;
    #[Locked]
    public int $resendSeconds = 60;
    public string $password = '';
    public string $password_confirmation = '';

    public function requestOtp(OtpService $otpService): void
    {
        $this->validate([
            'phone' => ['required', 'string', 'max:20'],
        ], [], ['phone' => 'เบอร์โทรศัพท์']);

        $result = $otpService->sendForPhone($this->phone, (string) request()->ip());

        $this->otpId = $result['otp']->id;
        $this->refCode = $result['otp']->ref_code;
        $this->maskedPhone = OtpService::maskPhone($result['otp']->phone);
        $this->debugOtp = $result['debug_code'];
        $this->resendSeconds = $result['resend_seconds'];
        $this->otpCode = '';
        $this->step = 2;

        $this->dispatch('otp-sent', seconds: $this->resendSeconds);
    }

    public function resendOtp(OtpService $otpService): void
    {
        $this->resetValidation();
        $result = $otpService->sendForPhone($this->phone, (string) request()->ip());

        $this->otpId = $result['otp']->id;
        $this->refCode = $result['otp']->ref_code;
        $this->maskedPhone = OtpService::maskPhone($result['otp']->phone);
        $this->debugOtp = $result['debug_code'];
        $this->resendSeconds = $result['resend_seconds'];
        $this->otpCode = '';

        session()->flash('otp_resent', 'ส่งรหัส OTP ใหม่เรียบร้อยแล้ว');
        $this->dispatch('otp-sent', seconds: $this->resendSeconds);
    }

    public function verifyOtp(OtpService $otpService): void
    {
        $this->validate([
            'otpCode' => ['required', 'digits:6'],
        ], [], ['otpCode' => 'รหัส OTP']);

        $otpService->verify((int) $this->otpId, $this->otpCode);

        $this->step = 3;
    }

    public function resetPassword(OtpService $otpService): void
    {
        $this->validate([
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ], [], ['password' => 'รหัสผ่านใหม่']);

        $otpService->resetPassword((int) $this->otpId, $this->password);

        session()->flash('status', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่');
        $this->redirect(route('login'));
    }

    public function backToPhone(): void
    {
        $this->resetValidation();
        $this->step = 1;
        $this->otpCode = '';
        $this->debugOtp = null;
    }

    public function render()
    {
        return view('livewire.auth.forgot-password-otp');
    }
}
