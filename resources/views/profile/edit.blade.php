<x-app-layout>
    <x-ui.page-header
        title="เปลี่ยนรหัสผ่าน"
        subtitle="บัญชี {{ auth()->user()->username }} ({{ auth()->user()->roleLabel() }})"
        icon="bi-key"
    />

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <header class="mb-3">
                        <h2 class="h5 fw-bold mb-1">ตั้งรหัสผ่านใหม่</h2>
                        <p class="text-muted small mb-0">กรอกรหัสผ่านปัจจุบันและกำหนดรหัสผ่านใหม่อย่างน้อย 8 ตัวอักษร</p>
                    </header>

                    @if (session('password_saved'))
                        <div class="alert alert-success cb-alert small py-2">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ session('password_saved') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.password') }}">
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

                        <button type="submit" class="btn btn-primary btn-touch px-4">
                            <i class="bi bi-check-lg"></i>บันทึกรหัสผ่านใหม่
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
