@extends($layout)

@section('title', 'Dashboard')

@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0 fw-bold">Dashboard Administrator</h3>
                </div>

                <div class="col-sm-6 text-end">
                    <span class="text-muted">
                        <i class="bi bi-calendar3"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-3 col-md-6 col-12">
                    <a href="{{ route('doctors.index') }}" class="text-decoration-none">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-info">
                                <i class="bi bi-person-badge"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text text-dark">
                                    Dokter
                                </span>

                                <span class="info-box-number text-dark">
                                    {{ $stats['jumlah_dokter'] }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <a href="{{ route('members.index') }}" class="text-decoration-none">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-success">
                                <i class="bi bi-people-fill"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text text-dark">
                                    Member
                                </span>

                                <span class="info-box-number text-dark">
                                    {{ $stats['jumlah_member'] }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <a href="{{ route('articles.index') }}" class="text-decoration-none">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-warning">
                                <i class="bi bi-journal-text"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text text-dark">
                                    Artikel
                                </span>

                                <span class="info-box-number text-dark">
                                    {{ $stats['jumlah_artikel'] }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <a href="{{ route('consultations.index') }}" class="text-decoration-none">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-danger">
                                <i class="bi bi-calendar2-check"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text text-dark">
                                    Booking
                                </span>

                                <span class="info-box-number text-dark">
                                    {{ $stats['jumlah_booking'] }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

            </div>


            @can('admin')
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="bi bi-lightning-charge-fill text-primary"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-lg-2 col-md-4 col-6">
                                <a href="{{ route('doctors.create') }}" class="btn btn-outline-primary w-100 py-3">
                                    <i class="bi bi-person-plus-fill fs-2 d-block mb-2"></i>
                                    Tambah Dokter
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <a href="{{ route('members.create') }}" class="btn btn-outline-success w-100 py-3">
                                    <i class="bi bi-people-fill fs-2 d-block mb-2"></i>
                                    Tambah Member
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <a href="{{ route('articles.create') }}" class="btn btn-outline-warning w-100 py-3">
                                    <i class="bi bi-journal-plus fs-2 d-block mb-2"></i>
                                    Tambah Artikel
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <a href="{{ route('services.create') }}" class="btn btn-outline-info w-100 py-3">
                                    <i class="bi bi-heart-pulse-fill fs-2 d-block mb-2"></i>
                                    Tambah Layanan
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <a href="{{ route('categories.create') }}" class="btn btn-outline-secondary w-100 py-3">
                                    <i class="bi bi-tags-fill fs-2 d-block mb-2"></i>
                                    Tambah Kategori
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <a href="{{ route('users.create') }}" class="btn btn-outline-dark w-100 py-3">
                                    <i class="bi bi-person-vcard-fill fs-2 d-block mb-2"></i>
                                    Tambah User
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="row">
                <div class="col-lg-6">
                    <div class="card card-outline card-primary shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                Konsultasi Aktif
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2>
                                        {{ $stats['jumlah_konsultasi_aktif'] }}
                                    </h2>
                                    <small class="text-muted">
                                        Pending & Confirmed
                                    </small>
                                </div>
                                <i class="bi bi-hourglass-split text-primary" style="font-size:40px"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-outline card-success shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                Konsultasi Selesai
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2>
                                        {{ $stats['jumlah_konsultasi_selesai'] }}
                                    </h2>

                                    <small class="text-muted">
                                        Completed
                                    </small>

                                </div>
                                <i class="bi bi-check-circle-fill text-success" style="font-size:40px"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        Statistik Aktivitas Booking
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height:400px">
                        <canvas id="aktivitasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($chart_labels);
        const dataBooking = @json($chart_data);

        new Chart(document.getElementById('aktivitasChart'), {

            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Booking Konsultasi',
                    data: dataBooking,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.15)',
                    fill: true,
                    tension: .3,
                    borderWidth: 3
                }]

            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

    </script>

@endsection