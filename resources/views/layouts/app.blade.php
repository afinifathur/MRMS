<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MRMS' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="admin-shell">
        <aside class="sidebar-desktop d-none d-lg-block">
            @include('layouts.partials.sidebar')
        </aside>

        <div class="content-wrapper">
            @include('layouts.partials.navbar')

            <main class="main-content">
                @include('layouts.partials.flash')
                @yield('content')
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>

    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-secondary-subtle">
            <div>
                <h5 class="offcanvas-title mb-0" id="mobileSidebarLabel">MRMS</h5>
                <div class="small text-white-50">Machine Reliability</div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('layouts.partials.sidebar')
        </div>
    </div>
</body>
</html>
