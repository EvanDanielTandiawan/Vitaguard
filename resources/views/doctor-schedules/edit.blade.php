@extends('layouts.adminlte4')
@section('title', 'Edit Jadwal Dokter')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Jadwal Dokter</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('doctor-schedules.index') }}">Jadwal Dokter</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Dokter: {{ $schedule->doctor->name ?? '-' }}</h3>
                        </div>
                        <div class="card-body">

                           
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                           
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong><i class="bi bi-exclamation-triangle-fill me-2"></i> Gagal Menyimpan!</strong>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('doctor-schedules.update', $schedule->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label>Hari</label>
                                    <select name="day_of_week" class="form-select" required>
                                        @foreach ($days as $i => $day)
                                            <option value="{{ $i }}"
                                                {{ (int) $schedule->day_of_week === $i ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Jam Mulai</label>
                                    <input type="time" name="start_time" class="form-control"
                                        value="{{ substr($schedule->start_time, 0, 5) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Jam Selesai</label>
                                    <input type="time" name="end_time" class="form-control"
                                        value="{{ substr($schedule->end_time, 0, 5) }}" required>
                                </div>

                                <div class="form-check mb-4">
                                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
                                        value="1" {{ $schedule->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Jadwal Aktif</label>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Simpan
                                    </button>
                                    <a href="{{ route('doctor-schedules.index') }}" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    @if (session('error'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Jadwal Bentrok!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Oke'
                });
            });
        </script>
    @endif
@endsection
