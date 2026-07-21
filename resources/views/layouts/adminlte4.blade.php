<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield("title")</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE 4 | Simple Tables" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
    <meta name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('adminlte4/css/adminlte.css') }}" />
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block"><a href="{{ route('home') }}" class="nav-link">Home</a></li>
                    <li class="nav-item d-none d-md-block"><a href="{{ route('contact') }}" class="nav-link">Contact</a>
                    </li>
                    <li class="nav-item d-none d-md-flex align-items-center text-muted small ms-2">
                        <i
                            class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">

                    <div class="navbar-collapse justify-content-end d-none d-lg-flex">
                        @auth
                            <div class="dropdown me-3">
                                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                    data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-2" style="font-size:1.4rem;"></i>
                                    <div>
                                        <div>{{ Auth::user()->name }}</div>
                                        <small>{{ ucfirst(Auth::user()->role) }}</small>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                            <i class="bi bi-person-gear me-2"></i> Edit Profile
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                                @csrf
                            </form>
                        @endauth
                    </div>

                </ul>
            </div>
        </nav>
        <aside class="app-sidebar bg-success shadow" data-bs-theme="dark">
            <div class="sidebar-brand text-center">
                <a href="{{ route('dashboard') }}" class="brand-link">
                    <span class="brand-text fw-light"><i class="bi bi-heart-fill me-2"></i>Vita Guard</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">

                        @if(Auth::user()->role == 'admin')

                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('doctors.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-person-badge"></i>
                                    <p>Doctors</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('members.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Members</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('doctor-schedules.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-calendar-week"></i>
                                    <p>Doctor Schedule</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('services.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-heart-pulse"></i>
                                    <p>Services</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('categories.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-folder"></i>
                                    <p>Categories</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('articles.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-newspaper"></i>
                                    <p>Articles</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('consultations.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-chat-dots"></i>
                                    <p>Bookings</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-person-lock"></i>
                                    <p>User Accounts</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('profile.edit') }}" class="nav-link">
                                    <i class="nav-icon bi bi-person-circle"></i>
                                    <p>My Profile</p>
                                </a>
                            </li>

                        @endif

                        @if(Auth::user()->role == 'dokter')

                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('doctor-schedules.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-calendar-week"></i>
                                    <p>My Schedule</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('consultations.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-chat-dots"></i>
                                    <p>Consultations</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('articles.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-newspaper"></i>
                                    <p>Articles</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('profile.edit') }}" class="nav-link">
                                    <i class="nav-icon bi bi-person-circle"></i>
                                    <p>My Profile</p>
                                </a>
                            </li>

                        @endif

                        @if(Auth::user()->role == 'member')

                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('catalog') }}" class="nav-link">
                                    <i class="nav-icon bi bi-heart-pulse"></i>
                                    <p>Service Catalog</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('consultations.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-chat-dots"></i>
                                    <p>My Consultations</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('profile.edit') }}" class="nav-link">
                                    <i class="nav-icon bi bi-person-circle"></i>
                                    <p>My Profile</p>
                                </a>
                            </li>

                        @endif

                    </ul>
                </nav>
            </div>
        </aside>
        <main class="app-main">
            @yield("content")
        </main>
        <footer class="app-footer">
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte4/js/adminlte.js') }}"></script>
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>
    @yield('scripts')
    @stack('modals')
    @stack('js')
</body>

</html>