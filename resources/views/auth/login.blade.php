<x-guest-layout>
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill fw-semibold">
            <i class="bi bi-shield-lock me-1"></i>ยินดีต้อนรับ
        </span>
        <h1 class="h4 fw-bold mb-1">เข้าสู่ระบบ</h1>
        <p class="text-muted small mb-0">กรอกชื่อผู้ใช้และรหัสผ่านที่ได้รับจากผู้ดูแลระบบ</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success cb-alert small py-2 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i>{{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger cb-alert small py-2 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label small fw-semibold">ชื่อผู้ใช้ (Username)</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input id="username" name="username" type="text" value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror"
                       placeholder="กรอกชื่อผู้ใช้"
                       autocomplete="username" autocapitalize="none" autofocus required>
            </div>
            @error('username')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3" x-data="{ show: false }">
            <label for="password" class="form-label small fw-semibold">รหัสผ่าน</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" name="password" :type="show ? 'text' : 'password'"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="กรอกรหัสผ่าน"
                       autocomplete="current-password" required>
                <button class="btn btn-light border" type="button" @click="show = !show" tabindex="-1" aria-label="แสดง/ซ่อนรหัสผ่าน">
                    <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check mb-0">
                <input id="remember" name="remember" type="checkbox" class="form-check-input" @checked(old('remember'))>
                <label for="remember" class="form-check-label small text-muted">จดจำการเข้าสู่ระบบ</label>
            </div>
            <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold">
                ลืมรหัสผ่าน?
            </a>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg btn-touch fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i>เข้าสู่ระบบ
            </button>
        </div>
    </form>
</x-guest-layout>
