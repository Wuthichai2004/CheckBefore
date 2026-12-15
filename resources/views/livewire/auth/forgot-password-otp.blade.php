<div>
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold">
                <i class="bi bi-shield-lock me-1"></i>กู้คืนรหัสผ่านด้วย OTP
            </span>
            <a href="{{ route('login') }}" class="small text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i>กลับเข้าสู่ระบบ
            </a>
        </div>
        <h1 class="h4 fw-bold mb-1">ลืมรหัสผ่าน</h1>
        <p class="text-muted small mb-0">
            @if ($step === 1)
                กรอกเบอร์โทรศัพท์ที่ลงทะเบียนไว้เพื่อรับรหัส OTP ทาง SMS
            @elseif ($step === 2)
                กรอกรหัส OTP 6 หลักที่ส่งไปยัง {{ $maskedPhone }}
            @else
                ยืนยันตัวตนสำเร็จ กรุณากำหนดรหัสผ่านใหม่ของคุณ
            @endif
        </p>
    </div>

    <div class="d-flex align-items-center gap-2 mb-4 small">
        <span class="badge rounded-pill {{ $step >= 1 ? 'bg-primary' : 'bg-light text-muted border' }}">1. เบอร์โทร</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="badge rounded-pill {{ $step >= 2 ? 'bg-primary' : 'bg-light text-muted border' }}">2. รหัส OTP</span>
        <i class="bi bi-chevron-right text-muted"></i>
        <span class="badge rounded-pill {{ $step >= 3 ? 'bg-primary' : 'bg-light text-muted border' }}">3. รหัสผ่านใหม่</span>
    </div>

    @if ($step === 1)
        <form wire:submit="requestOtp" novalidate>
            <div class="mb-4">
                <label for="phone" class="form-label small fw-semibold">เบอร์โทรศัพท์</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input wire:model="phone" id="phone" type="tel" inputmode="tel"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="เช่น 0812345678" autofocus required>
                </div>
                @error('phone')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg btn-touch fw-semibold" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="requestOtp"><i class="bi bi-send me-1"></i>ส่งรหัส OTP</span>
                    <span wire:loading wire:target="requestOtp"><span class="spinner-border spinner-border-sm me-1"></span>กำลังส่งรหัส OTP...</span>
                </button>
            </div>
        </form>
    @elseif ($step === 2)
        @if (session('otp_resent'))
            <div class="alert alert-success cb-alert small py-2 mb-3">
                <i class="bi bi-check-circle-fill me-1"></i>{{ session('otp_resent') }}
            </div>
        @endif

        @if ($debugOtp)
            <div class="alert alert-warning small py-2 mb-3">
                <div class="fw-semibold"><i class="bi bi-chat-dots me-1"></i>โหมดทดสอบ (Demo SMS)</div>
                <div>รหัส OTP ของคุณคือ <strong class="fs-6 font-monospace">{{ $debugOtp }}</strong> (Ref: <span class="font-monospace">{{ $refCode }}</span>)</div>
            </div>
        @endif

        @error('phone')
            <div class="alert alert-danger cb-alert small py-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
            </div>
        @enderror

        <form wire:submit="verifyOtp" novalidate>
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="otpCode" class="form-label small fw-semibold mb-0">รหัส OTP (6 หลัก)</label>
                    <span class="badge bg-light text-dark border font-monospace">Ref: {{ $refCode }}</span>
                </div>
                <input wire:model="otpCode" id="otpCode" type="text" inputmode="numeric" maxlength="6"
                       autocomplete="one-time-code"
                       class="form-control form-control-lg text-center fw-bold font-monospace @error('otpCode') is-invalid @enderror"
                       style="letter-spacing: .45em; font-size: 1.4rem"
                       placeholder="••••••" autofocus required>
                @error('otpCode')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg btn-touch fw-semibold" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="verifyOtp"><i class="bi bi-check2-circle me-1"></i>ยืนยันรหัส OTP</span>
                    <span wire:loading wire:target="verifyOtp"><span class="spinner-border spinner-border-sm me-1"></span>กำลังตรวจสอบ...</span>
                </button>
            </div>
        </form>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top small"
             x-data="{
                 seconds: {{ $resendSeconds }},
                 timer: null,
                 start(sec) {
                     clearInterval(this.timer);
                     this.seconds = sec;
                     this.timer = setInterval(() => {
                         if (this.seconds > 0) this.seconds--;
                         else clearInterval(this.timer);
                     }, 1000);
                 }
             }"
             x-init="start(seconds)"
             @otp-sent.window="start($event.detail.seconds)">
            <button type="button" wire:click="backToPhone" class="btn btn-link btn-sm p-0 text-decoration-none text-muted">
                เปลี่ยนเบอร์โทรศัพท์
            </button>
            <button type="button" wire:click="resendOtp" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                    :disabled="seconds > 0" wire:loading.attr="disabled">
                <span x-show="seconds > 0">ส่ง OTP ใหม่ใน <span x-text="seconds"></span> วินาที</span>
                <span x-show="seconds === 0">ส่งรหัส OTP อีกครั้ง</span>
            </button>
        </div>
    @else
        <form wire:submit="resetPassword" novalidate>
            <div class="mb-3" x-data="{ show: false }">
                <label for="new_password" class="form-label small fw-semibold">รหัสผ่านใหม่</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input wire:model="password" id="new_password" :type="show ? 'text' : 'password'"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="อย่างน้อย 8 ตัวอักษร" autocomplete="new-password" autofocus required>
                    <button class="btn btn-light border" type="button" @click="show = !show" tabindex="-1">
                        <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="new_password_confirmation" class="form-label small fw-semibold">ยืนยันรหัสผ่านใหม่</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input wire:model="password_confirmation" id="new_password_confirmation" type="password"
                           class="form-control @error('password_confirmation') is-invalid @enderror"
                           placeholder="กรอกรหัสผ่านใหม่อีกครั้ง" autocomplete="new-password" required>
                </div>
                @error('password_confirmation')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg btn-touch fw-semibold" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="resetPassword"><i class="bi bi-check-lg me-1"></i>บันทึกรหัสผ่านใหม่</span>
                    <span wire:loading wire:target="resetPassword"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
                </button>
            </div>
        </form>
    @endif
</div>
