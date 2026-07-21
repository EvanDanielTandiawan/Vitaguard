@extends('layouts.adminlte4')
@section('title', 'Jadwal Dokter')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Jadwal Dokter</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Jadwal Dokter</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row">
              
                <div class="col-md-12 mb-3">
                    <form method="GET" action="{{ route('doctor-schedules.index') }}" class="d-flex gap-2">
                        @if (Auth::user()->role === 'dokter')
                            <select class="form-select" style="max-width: 300px" disabled>
                                <option value="{{ $selectedDoctorId }}">{{ Auth::user()->name }}</option>
                            </select>
                        @else
                            <select name="doctor_id" class="form-select" style="max-width: 300px"
                                onchange="this.form.submit()">
                                <option value="">-- Semua Dokter --</option>
                                @foreach ($doctors as $d)
                                    <option value="{{ $d->id }}"
                                        {{ (string) $selectedDoctorId === (string) $d->id ? 'selected' : '' }}>
                                        {{ $d->name }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </form>
                </div>

              
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Jadwal</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('doctor-schedules.store') }}">
                                @csrf
                                <div class="form-group mb-3">
                                    <label>Dokter</label>
                                    @if (Auth::user()->role === 'dokter')
                                        <select class="form-select" disabled>
                                            <option value="{{ $selectedDoctorId }}">{{ Auth::user()->name }}</option>
                                        </select>
                                        <input type="hidden" name="doctor_id" value="{{ $selectedDoctorId }}">
                                    @else
                                        <select name="doctor_id" class="form-select" required>
                                            <option value="">-- Pilih Dokter --</option>
                                            @foreach ($doctors as $d)
                                                <option value="{{ $d->id }}"
                                                    {{ (string) $selectedDoctorId === (string) $d->id ? 'selected' : '' }}>
                                                    {{ $d->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                                <div class="form-group mb-3">
                                    <label>Hari</label>
                                    <select name="day_of_week" class="form-select" required>
                                        @foreach ($days as $i => $day)
                                            <option value="{{ $i }}">{{ $day }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Jam Mulai</label>
                                    <input type="time" name="start_time" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Jam Selesai</label>
                                    <input type="time" name="end_time" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Jadwal</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Dokter</th>
                                        <th>Hari</th>
                                        <th>Jam</th>
                                        <th>Status</th>
                                        <th style="width:160px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($schedules as $s)
                                        <tr>
                                            <td>{{ $s->doctor->name ?? '-' }}</td>
                                            <td>{{ $days[$s->day_of_week] ?? '-' }}</td>
                                            <td>{{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}</td>
                                            <td>
                                                @if ($s->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('doctor-schedules.edit', $s->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <form action="{{ route('doctor-schedules.destroy', $s->id) }}"
                                                    method="POST" class="d-inline-block"
                                                    onsubmit="return confirm('Hapus jadwal ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada jadwal.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
