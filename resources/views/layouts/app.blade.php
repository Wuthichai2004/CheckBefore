<!DOCTYPE html>
<html lang="th">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Check Before') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="{{ asset('css/checkbefore.css') }}?v=5" rel="stylesheet">
        @livewireStyles
    </head>
    <body>
        @php
            $authUser = auth()->user();
            $initial = mb_strtoupper(mb_substr($authUser->name, 0, 1));
            $showBottomNav = ! request()->routeIs('inspector.inspect');
        @endphp

        <aside class="cb-sidebar offcanvas-lg offcanvas-start text-white no-print" tabindex="-1" id="cbSidebar">
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none">
                    <span class="cb-brand-icon"><i class="bi bi-car-front-fill fs-5"></i></span>
                    <div>
                        <div class="fw-bold lh-sm">Check Before</div>
                        <div style="font-size: .7rem; color: #a1a1aa">ระบบตรวจสภาพรถ</div>
                    </div>
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#cbSidebar" aria-label="ปิดเมนู"></button>
            </div>

            <div class="p-3">
                <div class="cb-sidebar-user p-2 px-3 d-flex align-items-start gap-2">
                    <span class="cb-avatar mt-1">{{ $initial }}</span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold text-white text-truncate small">{{ $authUser->name }}</div>
                        <div class="text-secondary text-truncate" style="font-size: .75rem">
                            {{ $authUser->roleLabel() }}
                        </div>
                        @if ($authUser->school)
                            <div class="text-secondary lh-sm mt-1" style="font-size: .74rem; word-break: break-word;">
                                <i class="bi bi-building me-1"></i>{{ $authUser->school->name }}
                            </div>
                        @endif
                        @if ($authUser->branch)
                            <div class="text-secondary lh-sm mt-1" style="font-size: .72rem; word-break: break-word;">
                                <i class="bi bi-geo-alt me-1"></i>{{ $authUser->branch->name }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <nav class="nav flex-column px-2 pb-2 gap-1 flex-grow-1">
                @include('layouts.partials.menu')
            </nav>

            <div class="p-2 mt-auto border-top">
                <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <i class="bi bi-key"></i> เปลี่ยนรหัสผ่าน
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start text-danger-emphasis">
                        <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
                    </button>
                </form>
            </div>
        </aside>

        <div class="cb-main d-flex flex-column min-vh-100">
            <header class="navbar cb-mobile-topbar d-lg-none sticky-top no-print px-3">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#cbSidebar" aria-controls="cbSidebar" aria-label="เปิดเมนู">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold">
                        <span class="cb-brand-icon" style="width: 30px; height: 30px; border-radius: 8px; font-size: .9rem">
                            <i class="bi bi-car-front-fill"></i>
                        </span>
                        <span>Check Before</span>
                    </a>
                    <a href="{{ route('profile') }}" class="text-decoration-none" title="{{ $authUser->name }}">
                        <span class="cb-avatar cb-avatar-sm">{{ $initial }}</span>
                    </a>
                </div>
            </header>

            <main class="container-fluid px-3 px-lg-4 py-3 py-lg-4 flex-grow-1 {{ $showBottomNav ? 'cb-has-bottom-nav' : '' }}">
                <div class="cb-content-shell">
                    @if (session('success'))
                        <div class="alert alert-success cb-alert alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="ปิด"></button>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>

        @if ($showBottomNav)
            @include('layouts.partials.bottom-nav')
        @endif

        <div id="cb-lightbox" class="cb-lightbox" role="dialog" aria-modal="true">
            <button type="button" class="btn-close btn-close-white" aria-label="ปิด"></button>
            <img src="" alt="รูปขนาดใหญ่">
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('js/checkbefore.js') }}"></script>
        @livewireScripts
    </body>
</html>
