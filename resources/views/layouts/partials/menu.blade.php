@php
    $link = function (string $route, string $icon, string $label, ?string $active = null) {
        $isActive = request()->routeIs($active ?? $route);
        $class = $isActive ? 'nav-link active' : 'nav-link';
        return '<a href="'.route($route).'" class="'.$class.'"><i class="bi '.$icon.'"></i> '.e($label).'</a>';
    };
@endphp

@role('super-admin')
    {!! $link('admin.dashboard', 'bi-speedometer2', 'Dashboard') !!}
    <div class="nav-section">จัดการระบบ</div>
    {!! $link('admin.schools', 'bi-building', 'โรงเรียน') !!}
    {!! $link('users.index', 'bi-person-badge', 'บัญชี School Admin') !!}
    {!! $link('forms.index', 'bi-ui-checks', 'แบบฟอร์มกลาง', 'forms.*') !!}
    {!! $link('inspections.index', 'bi-clock-history', 'ประวัติการตรวจ', 'inspections.*') !!}
@endrole

@role('school-admin')
    {!! $link('school.dashboard', 'bi-speedometer2', 'Dashboard') !!}
    <div class="nav-section">แบบฟอร์มตรวจ</div>
    {!! $link('forms.index', 'bi-ui-checks', 'แบบฟอร์มตรวจ', 'forms.*') !!}
    {!! $link('school.branch-forms', 'bi-diagram-3', 'กำหนดฟอร์มให้สาขา') !!}
    <div class="nav-section">สาขาและผู้ใช้</div>
    {!! $link('school.branches', 'bi-shop', 'สาขา') !!}
    {!! $link('users.index', 'bi-person-badge', 'บัญชี Branch Admin') !!}
    <div class="nav-section">รายงาน</div>
    {!! $link('school.reports', 'bi-bar-chart', 'รายงานรายสาขา') !!}
    {!! $link('inspections.index', 'bi-clock-history', 'ประวัติการตรวจ', 'inspections.*') !!}
    <div class="nav-section">ตั้งค่า</div>
    {!! $link('school.settings', 'bi-gear', 'ตั้งค่าโรงเรียน') !!}
@endrole

@role('branch-admin')
    {!! $link('branch.dashboard', 'bi-speedometer2', 'Dashboard') !!}
    <div class="nav-section">จัดการสาขา</div>
    {!! $link('branch.vehicles', 'bi-car-front', 'รถ') !!}
    {!! $link('users.index', 'bi-people', 'ผู้ตรวจ') !!}
    {!! $link('inspections.index', 'bi-clock-history', 'ประวัติการตรวจ', 'inspections.*') !!}
@endrole

@role('inspector')
    {!! $link('inspector.forms', 'bi-clipboard-check', 'แบบฟอร์มตรวจ', 'inspector.*') !!}
    {!! $link('inspections.index', 'bi-clock-history', 'ประวัติการตรวจของฉัน', 'inspections.*') !!}
@endrole
