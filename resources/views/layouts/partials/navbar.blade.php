<header class="top-navbar">
    <nav class="navbar navbar-expand-lg px-3 px-lg-4">
        <div class="container-fluid p-0">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <div class="navbar-brand mb-0">Machine Reliability Management System</div>
                    <div class="small text-muted">Internal manufacturing dashboard</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <button class="btn btn-light border position-relative" type="button" data-bs-toggle="tooltip" data-bs-title="Notification placeholder">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger">3</span>
                </button>

                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold">{{ auth()->user()->name ?? 'LAN User' }}</div>
                        <div class="small text-muted">Manufacturing LAN</div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
