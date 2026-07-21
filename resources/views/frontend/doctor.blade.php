@extends('layouts.eshop') 

@section('title', 'Daftar Dokter')

@section('content')
<div class="py-5 bg-dark text-white text-center mb-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Stay Healthy</h1>
        <p class="lead text-muted">With our professional doctors</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        @forelse ($doctors as $doctor)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary align-self-start mb-2">
                            {{ $doctor->category->category_name ?? 'Umum' }}
                        </span>
                        <h4 class="card-title fw-bold text-dark mb-1">{{ $doctor->name }}</h4>
                        <p class="text-primary fw-semibold small mb-3">
                            Spesialisasi: {{ $doctor->specialization }}
                        </p>
                        <p class="text-muted small flex-grow-1">
                            {{ $doctor->bio ?? 'Tidak ada deskripsi profil untuk dokter ini.' }}
                        </p>
                        <hr class="text-muted opacity-25">
                        <div class="d-grid">
                           
                            <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-primary btn-block">
                                <i class="bi bi-person-bounding-box"></i> Lihat Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center my-5">
                <p class="text-muted fs-5">Belum ada data dokter yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection