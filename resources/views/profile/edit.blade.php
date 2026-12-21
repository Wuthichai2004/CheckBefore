<x-app-layout>
    <x-ui.page-header
        title="บัญชีและรหัสผ่าน"
        subtitle="บัญชี {{ auth()->user()->username }} ({{ auth()->user()->roleLabel() }})"
        icon="bi-key"
    />

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <header class="mb-3">
                        <h2 class="h5 fw-bold mb-1">ตั้งรหัสผ่านใหม่</h2>
                        <p class="text-muted small mb-0">กรอกรหัสผ่านปัจจุบันและกำหนดรหัสผ่านใหม่อย่างน้อย 8 ตัวอักษร</p>
                    </header>

                    @if (session('password_saved'))
                        <div class="alert alert-success cb-alert small py-2">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ session('password_saved') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.password') }}" class="d-flex flex-column flex-grow-1">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label small fw-semibold">รหัสผ่านปัจจุบัน</label>
                            <input id="current_password" name="current_password" type="password"
                                   class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                            @error('current_password')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">รหัสผ่านใหม่</label>
                            <input id="password" name="password" type="password"
                                   class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                            @error('password')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label small fw-semibold">ยืนยันรหัสผ่านใหม่</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                   class="form-control @error('password_confirmation') is-invalid @enderror" autocomplete="new-password" required>
                            @error('password_confirmation')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-auto">
                            <button type="submit" class="btn btn-primary btn-touch px-4">
                                <i class="bi bi-check-lg"></i>บันทึกรหัสผ่านใหม่
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <header class="mb-3">
                        <h2 class="h5 fw-bold mb-1">เบอร์โทรศัพท์สำหรับรับ OTP</h2>
                        <p class="text-muted small mb-0">ใช้ยืนยันตัวตนทาง SMS เมื่อกดลืมรหัสผ่านที่หน้าเข้าสู่ระบบ</p>
                    </header>

                    @if (session('phone_saved'))
                        <div class="alert alert-success cb-alert small py-2">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ session('phone_saved') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.phone') }}" class="d-flex flex-column flex-grow-1">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="phone" class="form-label small fw-semibold">เบอร์โทรศัพท์</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input id="phone" name="phone" type="tel" inputmode="tel"
                                       value="{{ old('phone', auth()->user()->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-auto">
                            <button type="submit" class="btn btn-primary btn-touch px-4">
                                <i class="bi bi-telephone-check"></i>บันทึกเบอร์โทรศัพท์
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
