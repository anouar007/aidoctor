<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Dashboard') — AIDoctor</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SB Admin 2 base framework -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Our premium overrides -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/ui.js'])
</head>

<body id="page-top" class="{{ !auth()->check() ? 'bg-gradient-primary' : '' }}">
@auth
    <!-- ───── Page Wrapper ───── -->
    <div id="wrapper">

        <!-- ═══════════════════════════════════
             SIDEBAR
        ════════════════════════════════════ -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Brand -->
            <a class="sidebar-brand d-flex align-items-center" href="{{ url('/') }}">
                <div class="sidebar-brand-icon">
                    <i class="fa-solid fa-stethoscope"></i>
                </div>
                <div class="sidebar-brand-text">
                    AIDoctor <sup>Pro</sup>
                </div>
            </a>

            <!-- Mobile Close Button -->
            <button class="d-md-none border-0 bg-transparent text-white position-absolute" id="sidebarClose" style="top: 1.5rem; right: 1rem; z-index: 1060; font-size: 1.25rem;">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item {{ request()->is('/') || request()->is('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/') }}" data-label="Dashboard">
                    <i class="fa-solid fa-fw fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('daily*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('daily.index') }}" data-label="Daily Briefing">
                    <i class="fa-solid fa-fw fa-bolt"></i>
                    <span>Daily Briefing</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Clinic</div>


            <!-- Patients -->
            <li class="nav-item {{ request()->is('patients*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/patients') }}" data-label="Patients">
                    <i class="fa-solid fa-fw fa-users"></i>
                    <span>Patients</span>
                </a>
            </li>

            <!-- Appointments -->
            <li class="nav-item {{ request()->is('appointments*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/appointments') }}" data-label="Appointments">
                    <i class="fa-solid fa-fw fa-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>

            <!-- Consultations -->
            <li class="nav-item {{ request()->is('consultations*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/consultations') }}" data-label="Consultations">
                    <i class="fa-solid fa-fw fa-file-medical"></i>
                    <span>Consultations</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Management</div>

            <!-- Invoices -->
            <li class="nav-item {{ request()->is('invoices*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/invoices') }}" data-label="Billing & Invoices">
                    <i class="fa-solid fa-fw fa-file-invoice-dollar"></i>
                    <span>Billing &amp; Invoices</span>
                </a>
            </li>

            <!-- Inventory -->
            <li class="nav-item {{ request()->is('inventory*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/inventory') }}" data-label="Inventory">
                    <i class="fa-solid fa-fw fa-boxes-stacked"></i>
                    <span>Inventory</span>
                </a>
            </li>

            <!-- Reports -->
            <li class="nav-item {{ request()->is('analytics*') || request()->is('reports*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/analytics') }}" data-label="Analytics & Reports">
                    <i class="fa-solid fa-fw fa-chart-line"></i>
                    <span>Analytics &amp; Reports</span>
                </a>
            </li>

            <!-- Staff -->
            <li class="nav-item {{ request()->is('staff*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/staff') }}" data-label="HR & Staff">
                    <i class="fa-solid fa-fw fa-user-nurse"></i>
                    <span>HR &amp; Staff</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- ═══ End Sidebar ═══ -->

        <!-- Sidebar Overlay (Mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ═══════════════════════════════════
             CONTENT WRAPPER
        ════════════════════════════════════ -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- ─── TOPBAR ─── -->
                <nav class="navbar navbar-expand navbar-light topbar static-top" style="background:#fff; padding: 0 1.5rem; height:65px; border-bottom:1px solid #e2e8f0; box-shadow: 0 1px 10px rgba(0,0,0,0.05);">

                    <!-- Sidebar Toggle (mobile) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars" style="color:#64748b;"></i>
                    </button>

                    <!-- Spacer -->
                    <div class="ml-auto d-flex align-items-center" style="gap:12px;">

                        <!-- Clock badge -->
                        <div class="d-none d-sm-flex align-items-center" style="gap:6px; background:#f0fdfa; border-radius:8px; padding:6px 12px; border:1px solid #ccfbf1;">
                            <i class="fa-regular fa-clock" style="color:#14b8a6; font-size:0.8rem;"></i>
                            <span id="topbar-time" style="font-size:0.8rem; font-weight:600; color:#0f766e;"></span>
                        </div>

                        <div class="topbar-divider d-none d-sm-block" style="border-left:1px solid #e2e8f0; height:30px;"></div>

                        <!-- User Dropdown -->
                        <div class="nav-item dropdown no-arrow" style="list-style:none;">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                               role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                               style="gap:10px; text-decoration:none;">
                                <div style="text-align:right;">
                                    <div style="font-size:0.85rem; font-weight:600; color:#1e293b; line-height:1.2;">{{ auth()->user()->name }}</div>
                                    <div style="font-size:0.72rem; color:#64748b;">Administrator</div>
                                </div>
                                <img class="img-profile rounded-circle"
                                     src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=14b8a6&color=ffffff&bold=true"
                                     style="width:38px; height:38px; border:2px solid #14b8a6;">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="userDropdown"
                                 style="border-radius:14px; border:1px solid #e2e8f0; box-shadow:0 10px 40px rgba(0,0,0,0.12); padding:0.5rem; min-width:180px;">
                                <div style="padding:0.75rem 1rem; border-bottom:1px solid #f1f5f9; margin-bottom:0.25rem;">
                                    <div style="font-size:0.8rem; font-weight:700; color:#1e293b;">{{ auth()->user()->name }}</div>
                                    <div style="font-size:0.72rem; color:#94a3b8;">{{ auth()->user()->email }}</div>
                                </div>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}"
                                   style="border-radius:8px; padding:0.5rem 1rem; font-size:0.85rem; font-weight:500; color:#1e293b; display:flex; align-items:center; gap:8px;">
                                    <i class="fas fa-user-cog fa-sm text-primary"></i> My Profile
                                </a>
                                <div style="margin: 0.25rem 0.5rem; border-top:1px solid #f1f5f9;"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal"
                                   style="border-radius:8px; padding:0.5rem 1rem; font-size:0.85rem; font-weight:500; color:#ef4444; display:flex; align-items:center; gap:8px;">
                                    <i class="fas fa-sign-out-alt fa-sm"></i> Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                </nav>
                <!-- ─── End Topbar ─── -->

                <!-- ─── Page Content ─── -->
                <div class="container-fluid">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif


                    @yield('content')


                </div>
                <!-- ─── End Page Content ─── -->

            </div>
            <!-- End Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer">
                <div class="container my-auto">
                    <div class="text-center" style="font-size:0.8rem; color:#94a3b8;">
                        Copyright &copy; AIDoctor {{ date('Y') }} &nbsp;&middot;&nbsp; All rights reserved
                    </div>
                </div>
            </footer>

        </div>
        <!-- ═══ End Content Wrapper ═══ -->

    </div>
    <!-- End Page Wrapper -->

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top"
       style="position:fixed; right:1.5rem; bottom:1.5rem; z-index:999;">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius:16px; overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0a1628,#14b8a6); color:#fff; border:none;">
                    <h5 class="modal-title" style="color:#fff; font-weight:700;">Sign Out</h5>
                    <button class="close" type="button" data-dismiss="modal" style="color:#fff;">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="font-size:0.875rem; color:#64748b; padding:1.25rem 1.5rem;">
                    Are you sure you want to end your current session?
                </div>
                <div class="modal-footer" style="border-top:1px solid #e2e8f0; padding:0.75rem 1.5rem; gap:8px;">
                    <button class="btn btn-secondary btn-sm" type="button" data-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button class="btn btn-danger btn-sm" type="submit">
                            <i class="fa-solid fa-sign-out-alt mr-1"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@else
    <!-- Guest Content (Login) -->
    <div class="container">
        @yield('content')
    </div>
@endauth

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js"></script>

<!-- Live clock in topbar -->
<script>
(function () {
    function updateClock() {
        var el = document.getElementById('topbar-time');
        if (!el) return;
        var now = new Date();
        var h = String(now.getHours()).padStart(2, '0');
        var m = String(now.getMinutes()).padStart(2, '0');
        el.textContent = h + ':' + m;
    }
    updateClock();
    setInterval(updateClock, 30000);
})();
</script>

<!-- Custom Sidebar Collapse (overrides SB Admin 2 default) -->
<script>
(function () {
    var STORAGE_KEY = 'sidebar_collapsed';
    var body = document.body;
    var sidebar = document.getElementById('accordionSidebar');
    var wrapper = document.getElementById('wrapper');
    var toggleBtn = document.getElementById('sidebarToggle');
    var mobileToggleBtn = document.getElementById('sidebarToggleTop');
    var closeBtn = document.getElementById('sidebarClose');
    var overlay = document.getElementById('sidebarOverlay');

    function setCollapsed(collapsed) {
        if (collapsed) {
            body.classList.add('sidebar-mini');
            wrapper && wrapper.classList.add('toggled');
        } else {
            body.classList.remove('sidebar-mini');
            wrapper && wrapper.classList.remove('toggled');
        }
        localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
    }

    function toggleMobile() {
        body.classList.toggle('sidebar-toggled');
        sidebar.classList.toggle('toggled');
    }

    function closeMobile() {
        body.classList.remove('sidebar-toggled');
        sidebar.classList.remove('toggled');
        if (wrapper) wrapper.classList.remove('toggled');
    }

    // Restore state on load (Desktop only)
    if (window.innerWidth > 768 && localStorage.getItem(STORAGE_KEY) === '1') {
        setCollapsed(true);
    }

    // Toggle on button click (Desktop)
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            var isNowCollapsed = !body.classList.contains('sidebar-mini');
            setCollapsed(isNowCollapsed);
        });
    }

    // Mobile Toggle
    if (mobileToggleBtn) {
        mobileToggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            toggleMobile();
        });
    }

    // Mobile Close mechanisms
    if (closeBtn) {
        closeBtn.onclick = function() { closeMobile(); };
    }
    if (overlay) {
        overlay.onclick = function() { closeMobile(); };
    }
})();
</script>

@stack('scripts')
</body>
</html>
