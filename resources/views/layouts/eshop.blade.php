<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>@yield('title', 'My Health - Layanan Kesehatan')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('frontend/home-styles.css') }}" rel="stylesheet" />
    <style>
        :root {
            --primary: #0066cc;
            --primary-light: #e8f1fb;
        }

        body {
            background-color: #f5f7fa;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
        }

        .navbar {
            border-bottom: 2px solid #e9ecef;
        }

        .nav-link.active-page {
            color: var(--primary) !important;
            font-weight: 600;
        }

        .page-header {
            background-color: var(--primary);
            color: white;
            padding: 2rem 0 1.5rem;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
        }

        .page-header .breadcrumb {
            margin: 0;
        }

        .page-header .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
        }

        .page-header .breadcrumb-item.active {
            color: rgba(255, 255, 255, 0.95);
        }

        .page-header .breadcrumb-item+.breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.5);
        }

        .main-content {
            padding-bottom: 3rem;
        }

        .timestamp-info {
            color: #6c757d;
            font-size: 0.85rem;
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('catalog') }}">
                <i class="bi bi-heart-pulse-fill text-danger me-1"></i> My Health
            </a>
            <span class="timestamp-info d-none d-md-inline ms-2">
                <i
                    class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
            </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalog*') && !request()->routeIs('catalog.doctors') ? 'active-page' : '' }}"
                            href="{{ route('catalog') }}">
                            <i class="bi bi-grid me-1"></i>Katalog
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->role === 'member')
                            {{-- Menu Daftar Dokter yang disisipkan --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('catalog.doctors') ? 'active-page' : '' }}"
                                    href="{{ route('catalog.doctors') }}">
                                    <i class="bi bi-person-lines-fill me-1"></i>Daftar Dokter
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('consultations*') ? 'active-page' : '' }}"
                                    href="{{ route('consultations.index') }}">
                                    <i class="bi bi-chat-dots me-1"></i>Konsultasi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('articles*') ? 'active-page' : '' }}"
                                    href="{{ route('articles.index') }}">
                                    <i class="bi bi-journal-medical me-1"></i>Artikel Kesehatan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('service-selection') ? 'active-page' : '' }}"
                                    href="{{ route('service-selection') }}">
                                    <i class="bi bi-clipboard2-pulse me-1"></i>Pilihan Layanan
                                    @php $cartCount = count(session('cart', [])); @endphp
                                    @if($cartCount > 0)
                                        <span class="badge bg-danger">{{ $cartCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                                </a>
                            </li>
                        @endif
                        <li class="nav-item ms-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item text-danger" type="submit">
                                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Page Header (tidak tampil di catalog karena catalog punya hero sendiri) --}}
    @if(!request()->routeIs('catalog') && !request()->routeIs('service-selection'))
        @hasSection('page_title')
            <div class="page-header">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h1>@yield('page_title')</h1>
                        @hasSection('breadcrumb')
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- Hero hanya di katalog --}}
    @if(request()->routeIs('catalog'))
        <header class="bg-dark py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Stay Healthy</h1>
                    <p class="lead fw-normal text-white-50 mb-0">With our services</p>
                </div>
            </div>
        </header>
    @endif

    {{-- Main Content --}}
    <main class="main-content">
        @if(request()->routeIs('catalog') || request()->routeIs('service-selection'))
            <section class="py-5">
                <div class="container px-4 px-lg-5 mt-5">
                    @yield('content')
                </div>
            </section>
        @else
            <div class="container py-4">
                @yield('content')
            </div>
        @endif
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/home-scripts.js') }}"></script>

    @stack('modals')
    @stack('scripts')
    @yield('scripts')
</body>

</html>