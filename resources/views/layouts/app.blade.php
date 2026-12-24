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
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="{{ asset('css/checkbefore.css') }}?v=10" rel="stylesheet">
        @livewireStyles
    </head>
    <body>
        @php
            $authUser = auth()->user();
            $authSchool = $authUser->school;
            $schoolLogo = $authSchool?->logoUrl();
            $initial = mb_strtoupper(mb_substr($authUser->name, 0, 1));
            $showBottomNav = ! request()->routeIs('inspector.inspect');
        @endphp

        <aside class="cb-sidebar offcanvas-lg offcanvas-start text-white no-print" tabindex="-1" id="cbSidebar">
            <div class="d-flex align-items-center justify-content-between gap-2 p-3 border-bottom">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none min-w-0 flex-grow-1">
                    @if ($authSchool)
                        <span data-brand-logo-slot="desktop" class="flex-shrink-0">
                            @if ($schoolLogo)
                                <img src="{{ $schoolLogo }}" alt="" class="cb-brand-logo">
                            @else
                                <span class="cb-brand-icon"><i class="bi bi-car-front-fill fs-5"></i></span>
                            @endif
                        </span>
                        <div class="min-w-0">
                            <div class="fw-bold lh-sm small" style="word-break: break-word;" data-brand-name>{{ $authSchool->name }}</div>
                            <div style="font-size: .7rem; color: #a1a1aa">Check Before · ระบบตรวจสภาพรถ</div>
                        </div>
                    @else
                        <span class="cb-brand-icon"><i class="bi bi-car-front-fill fs-5"></i></span>
                        <div class="min-w-0">
                            <div class="fw-bold lh-sm">Check Before</div>
                            <div style="font-size: .7rem; color: #a1a1aa">ระบบตรวจสภาพรถ</div>
                        </div>
                    @endif
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none flex-shrink-0" data-bs-dismiss="offcanvas" data-bs-target="#cbSidebar" aria-label="ปิดเมนู"></button>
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
                                <i class="bi bi-building me-1"></i><span data-brand-name>{{ $authUser->school->name }}</span>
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
                <button type="button" class="nav-link cb-nav-logout w-100 border-0 bg-transparent text-start"
                        data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">
                    <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
                </button>
            </div>
        </aside>

        <div class="cb-main d-flex flex-column min-vh-100">
            <header class="navbar cb-mobile-topbar d-lg-none sticky-top no-print px-3">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#cbSidebar" aria-controls="cbSidebar" aria-label="เปิดเมนู">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold min-w-0 mx-2">
                        @if ($authSchool)
                            <span data-brand-logo-slot="mobile" class="flex-shrink-0">
                                @if ($schoolLogo)
                                    <img src="{{ $schoolLogo }}" alt="" class="cb-brand-logo cb-brand-logo-sm">
                                @else
                                    <span class="cb-brand-icon" style="width: 30px; height: 30px; border-radius: 8px; font-size: .9rem">
                                        <i class="bi bi-car-front-fill"></i>
                                    </span>
                                @endif
                            </span>
                            <span class="text-truncate small" data-brand-name>{{ $authSchool->name }}</span>
                        @else
                            <span class="cb-brand-icon" style="width: 30px; height: 30px; border-radius: 8px; font-size: .9rem">
                                <i class="bi bi-car-front-fill"></i>
                            </span>
                            <span class="text-truncate">Check Before</span>
                        @endif
                    </a>
                    <a href="{{ route('profile') }}" class="text-decoration-none" title="{{ $authUser->name }}">
                        <span class="cb-avatar cb-avatar-sm">{{ $initial }}</span>
                    </a>
                </div>
            </header>

            <main class="container-fluid px-3 px-lg-4 py-3 py-lg-4 flex-grow-1 {{ $showBottomNav ? 'cb-has-bottom-nav' : '' }}">
                <div class="cb-content-shell">
                    @if ($flash)
                        <x-ui.flash />
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>

        @if ($showBottomNav)
            @include('layouts.partials.bottom-nav')
        @endif

        <div class="modal fade cb-confirm-modal no-print" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="cb-confirm-icon flex-shrink-0">
                                <i class="bi bi-box-arrow-right"></i>
                            </span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                    <h2 class="h6 fw-bold mb-0 text-dark" id="logoutConfirmModalLabel">ยืนยันการออกจากระบบ</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>
                                </div>
                                <p class="text-muted small mb-0 lh-base">
                                    คุณต้องการออกจากระบบจากบัญชี <strong class="text-dark">{{ $authUser->name }}</strong> ใช่หรือไม่?
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer cb-confirm-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 fw-semibold">
                                <i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="cb-lightbox" class="cb-lightbox" role="dialog" aria-modal="true">
            <button type="button" class="btn-close btn-close-white" aria-label="ปิด"></button>
            <img src="" alt="รูปขนาดใหญ่">
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="{{ asset('js/checkbefore.js') }}?v=8"></script>
        @livewireScripts
    </body>
</html>
