<!DOCTYPE html>
<html lang="th">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>พิมพ์ผลตรวจ #{{ $inspection->id }} - {{ $inspection->school?->name }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="{{ asset('css/checkbefore.css') }}?v=11" rel="stylesheet">
    </head>
    <body class="bg-white">
        <div class="container py-3" style="max-width: 900px">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom no-print">
                <a href="{{ route('inspections.show', $inspection) }}"
                   onclick="if (window.opener && !window.opener.closed) { window.opener.focus(); window.close(); return false; }"
                   class="btn btn-light">
                    <i class="bi bi-arrow-left me-1"></i>กลับหน้ารายละเอียด
                </a>
                <button type="button" onclick="window.print()" class="btn btn-primary fw-semibold">
                    <i class="bi bi-printer me-1"></i>พิมพ์เอกสารนี้
                </button>
            </div>

            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3 gap-3">
                <div class="d-flex align-items-center gap-3">
                    @if ($inspection->school?->logoUrl())
                        <img src="{{ $inspection->school->logoUrl() }}" alt="โลโก้โรงเรียน" style="max-height: 68px; max-width: 140px; object-fit: contain">
                    @endif
                    <div>
                        <h1 class="h4 fw-bold mb-0">{{ $inspection->school?->name }}</h1>
                        <div class="text-muted">ใบรายงานตรวจสอบสภาพรถก่อนใช้งาน (Check Before)</div>
                    </div>
                </div>
                <div class="text-end small">
                    <div class="fw-semibold">เลขที่ #{{ $inspection->id }}</div>
                    <div>วันที่ {{ $inspection->inspected_at->format('d/m/Y H:i') }} น.</div>
                </div>
            </div>

            <table class="table table-bordered table-sm mb-3">
                <tbody>
                    <tr>
                        <th class="table-light" style="width: 18%">แบบฟอร์ม</th>
                        <td style="width: 32%">{{ $inspection->form_name }}</td>
                        <th class="table-light" style="width: 18%">สาขา</th>
                        <td style="width: 32%">{{ $inspection->branch?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="table-light">ทะเบียนรถ</th>
                        <td>{{ $inspection->vehicle?->label() ?? '-' }} ({{ $inspection->vehicle?->vehicle_type }})</td>
                        <th class="table-light">เลขไมล์</th>
                        <td>{{ number_format($inspection->mileage) }} กม.</td>
                    </tr>
                    <tr>
                        <th class="table-light">ผู้ตรวจ</th>
                        <td>{{ $inspection->user?->name ?? '-' }}</td>
                        <th class="table-light">สรุปผล</th>
                        <td>
                            ผ่าน {{ $inspection->pass_count }} ข้อ / ไม่ผ่าน {{ $inspection->fail_count }} ข้อ
                        </td>
                    </tr>
                    @if ($inspection->note)
                        <tr>
                            <th class="table-light">หมายเหตุรวม</th>
                            <td colspan="3">{{ $inspection->note }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            @foreach ($groups as $categoryName => $answers)
                <h2 class="h6 fw-bold mt-3 mb-2">{{ $categoryName }}</h2>
                <table class="table table-bordered table-sm align-middle print-table mb-3">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 7%" class="text-center">#</th>
                            <th>รายการตรวจ</th>
                            <th style="width: 14%" class="text-center">ผลตรวจ</th>
                            <th style="width: 28%">หมายเหตุ / รูปแนบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($answers as $index => $answer)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $answer->item_title }}</td>
                                <td class="text-center fw-semibold {{ $answer->result === 'pass' ? 'text-success' : 'text-danger' }}">
                                    {{ $answer->result === 'pass' ? 'ผ่าน' : 'ไม่ผ่าน' }}
                                </td>
                                <td>
                                    @if ($answer->note)
                                        <div class="small">{{ $answer->note }}</div>
                                    @endif
                                    @if ($answer->photoUrl())
                                        <img src="{{ $answer->photoUrl() }}" alt="รูปแนบ" style="max-height: 70px; margin-top: 4px; border: 1px solid #ddd">
                                    @endif
                                    @if (! $answer->note && ! $answer->photoUrl())
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach

            <div class="row mt-5 pt-3 text-center small">
                <div class="col-6">
                    <div>ลงชื่อ .................................................... ผู้ตรวจ</div>
                    <div class="mt-1">({{ $inspection->user?->name ?? '....................................' }})</div>
                </div>
                <div class="col-6">
                    <div>ลงชื่อ .................................................... ผู้ดูแลสาขา</div>
                    <div class="mt-1">(....................................................)</div>
                </div>
            </div>
        </div>
    </body>
</html>
