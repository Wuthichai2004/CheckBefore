<nav class="cb-bottom-nav d-lg-none no-print" aria-label="เมนูหลักมือถือ">
    @role('super-admin')
        <a href="{{ route('admin.dashboard') }}" class="cb-bottom-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>ภาพรวม</span>
        </a>
        <a href="{{ route('admin.schools') }}" class="cb-bottom-nav-item {{ request()->routeIs('admin.schools') ? 'active' : '' }}">
            <i class="bi bi-building"></i><span>โรงเรียน</span>
        </a>
        <a href="{{ route('users.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i><span>ผู้ใช้</span>
        </a>
        <a href="{{ route('forms.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('forms.*') ? 'active' : '' }}">
            <i class="bi bi-ui-checks"></i><span>ฟอร์มกลาง</span>
        </a>
        <a href="{{ route('inspections.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i><span>ประวัติ</span>
        </a>
    @endrole

    @role('school-admin')
        <a href="{{ route('school.dashboard') }}" class="cb-bottom-nav-item {{ request()->routeIs('school.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>ภาพรวม</span>
        </a>
        <a href="{{ route('forms.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('forms.*') ? 'active' : '' }}">
            <i class="bi bi-ui-checks"></i><span>ฟอร์ม</span>
        </a>
        <a href="{{ route('school.branches') }}" class="cb-bottom-nav-item {{ request()->routeIs('school.branches') ? 'active' : '' }}">
            <i class="bi bi-shop"></i><span>สาขา</span>
        </a>
        <a href="{{ route('inspections.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i><span>ประวัติ</span>
        </a>
        <button type="button" class="cb-bottom-nav-item" data-bs-toggle="offcanvas" data-bs-target="#cbSidebar">
            <i class="bi bi-grid"></i><span>เพิ่มเติม</span>
        </button>
    @endrole

    @role('branch-admin')
        <a href="{{ route('branch.dashboard') }}" class="cb-bottom-nav-item {{ request()->routeIs('branch.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>ภาพรวม</span>
        </a>
        <a href="{{ route('branch.vehicles') }}" class="cb-bottom-nav-item {{ request()->routeIs('branch.vehicles') ? 'active' : '' }}">
            <i class="bi bi-car-front"></i><span>รถ</span>
        </a>
        <a href="{{ route('users.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span>ผู้ตรวจ</span>
        </a>
        <a href="{{ route('inspections.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i><span>ประวัติ</span>
        </a>
    @endrole

    @role('inspector')
        <a href="{{ route('inspector.forms') }}" class="cb-bottom-nav-item {{ request()->routeIs('inspector.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i><span>ตรวจรถ</span>
        </a>
        <a href="{{ route('inspections.index') }}" class="cb-bottom-nav-item {{ request()->routeIs('inspections.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i><span>ประวัติ</span>
        </a>
        <a href="{{ route('profile') }}" class="cb-bottom-nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-key"></i><span>รหัสผ่าน</span>
        </a>
    @endrole
</nav>
