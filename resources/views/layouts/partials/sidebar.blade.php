@php
    $sections = [
        [
            'title' => 'Dashboard',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'bi-speedometer2', 'active' => request()->routeIs('dashboard')],
            ],
        ],
        [
            'title' => 'Administration',
            'items' => [
                ['label' => 'Users', 'route' => 'users.index', 'icon' => 'bi-people', 'active' => request()->routeIs('users.*')],
                ['label' => 'Roles', 'route' => 'roles.index', 'icon' => 'bi-person-badge', 'active' => request()->routeIs('roles.*')],
                ['label' => 'Departments', 'route' => 'departments.index', 'icon' => 'bi-diagram-3', 'active' => request()->routeIs('departments.*')],
            ],
        ],
        [
            'title' => 'Assets',
            'items' => [
                ['label' => 'Machines', 'route' => 'machines.index', 'icon' => 'bi-cpu', 'active' => request()->routeIs('machines.*')],
                ['label' => 'Machine Passports', 'route' => 'machines.index', 'icon' => 'bi-folder2-open', 'active' => request()->routeIs('machine-documents.*')],
            ],
        ],
    ];
@endphp

<div class="sidebar-brand">
    <div class="d-flex align-items-center gap-3">
        <div class="sidebar-brand-mark">
            <i class="bi bi-gear-wide-connected"></i>
        </div>
        <div>
            <div class="fw-bold text-white">MRMS</div>
            <div class="small text-white-50">Internal Reliability System</div>
        </div>
    </div>
</div>

<div class="sidebar-menu">
    @foreach ($sections as $section)
        <div class="sidebar-section-title">{{ $section['title'] }}</div>
        @foreach ($section['items'] as $item)
            <a class="sidebar-link {{ $item['active'] ? 'active' : '' }}" href="{{ route($item['route']) }}">
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    @endforeach
</div>
