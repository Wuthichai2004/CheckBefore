<!DOCTYPE html>
<html lang="th">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>เข้าสู่ระบบ - {{ config('app.name', 'Check Before') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="{{ asset('css/checkbefore.css') }}?v=11" rel="stylesheet">
        @livewireStyles
    </head>
    <body class="cb-auth-bg d-flex flex-column justify-content-center align-items-center min-vh-100 p-3">
        <div class="text-center text-white mb-3 d-md-none">
            <span class="cb-brand-icon mb-2" style="width: 54px; height: 54px; font-size: 1.7rem; border-radius: 14px">
                <i class="bi bi-car-front-fill"></i>
            </span>
            <div class="fs-3 fw-bold">Check Before</div>
            <div class="small" style="color: #ffd6b8">ระบบตรวจสอบสภาพรถก่อนใช้งาน</div>
        </div>

        <div class="cb-auth-shell bg-white">
            <div class="row g-0">
                <div class="col-md-5 d-none d-md-flex flex-column justify-content-center p-4 p-lg-5 cb-auth-brand-panel">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="cb-brand-icon" style="width: 44px; height: 44px; font-size: 1.4rem">
                                <i class="bi bi-car-front-fill"></i>
                            </span>
                            <span class="fs-4 fw-bold">Check Before</span>
                        </div>
                        <h2 class="h4 fw-bold mb-0 lh-base">ตรวจสภาพรถก่อนใช้งาน<br>มั่นใจทุกการฝึกขับขี่</h2>
                    </div>
                </div>

                <div class="col-md-7 p-4 p-sm-5 d-flex flex-column justify-content-center">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        @livewireScripts
    </body>
</html>
