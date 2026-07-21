@php
    $userRole = strtolower(Auth::user()->role);
@endphp

@extends($layout)
@section('title', 'Konsultasi Saya')

@section('content')
    <div class="{{ $userRole === 'member' ? 'container py-5' : 'app-content-header' }}">
        @if ($userRole !== 'member')
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Daftar Konsultasi</h3>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="{{ $userRole === 'member' ? 'container' : 'app-content' }}">
        <div class="{{ $userRole === 'member' ? '' : 'container-fluid' }}">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-dark fw-semibold">
                        @if ($userRole === 'dokter')
                            <i class="bi bi-list-task me-2 text-primary"></i>Daftar semua permintaan konsultasi dari pasien.
                        @elseif($userRole === 'member')
                            <i class="bi bi-calendar-check me-2 text-primary"></i>Daftar semua konsultasi Anda dengan dokter.
                        @else
                            <i class="bi bi-shield-check me-2 text-primary"></i>Daftar semua log konsultasi sistem (Admin).
                        @endif
                    </h5>

                    @if ($userRole === 'member')
                        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#modalCreate">
                            <i class="bi bi-plus-lg me-1"></i> Konsultasi Baru
                        </button>
                    @endif
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary">
                                <tr>
                                    @if ($userRole === 'dokter')
                                        <th>Pasien</th>
                                    @else
                                        <th>Dokter</th>
                                    @endif
                                    <th>Layanan</th>
                                    <th>Jadwal</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th style="width:140px" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($consultations as $c)
                                    <tr>
                                        @if ($userRole === 'dokter')
                                            <td class="fw-semibold">
                                                @if ($c->member instanceof \Illuminate\Database\Eloquent\Collection)
                                                    {{ $c->member->first()->name ?? 'Pasien Umum' }}
                                                @else
                                                    {{ $c->member->name ?? 'Pasien Umum' }}
                                                @endif
                                            </td>
                                        @else
                                            <td class="fw-semibold">{{ $c->doctor->name ?? '-' }}</td>
                                        @endif

                                        <td>
                                            @if ($c->services->isNotEmpty())
                                                @foreach ($c->services as $serv)
                                                    <span
                                                        class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">{{ $serv->service_name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <i class="bi bi-calendar3 text-muted me-1"></i>
                                            {{ \Carbon\Carbon::parse($c->schedule)->format('d M Y, H:i') }}
                                        </td>
                                        <td>
                                            @php
                                                $statusColor = match ($c->status) {
                                                    'confirmed' => 'success',
                                                    'done' => 'primary',
                                                    'cancelled' => 'danger',
                                                    'pending' => 'warning',
                                                    default => 'warning',
                                                };
                                            @endphp
                                            <span
                                                class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-2 py-1">
                                                {{ ucfirst($c->status ?? 'pending') }}
                                            </span>
                                        </td>
                                        <td class="text-muted text-truncate" style="max-width: 200px;">
                                            {{ $c->notes ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('consultations.show', $c->id) }}"
                                                class="btn btn-outline-primary btn-sm px-3">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i
                                                class="bi bi-chat-square-text fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                            Belum ada riwayat konsultasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

   
    @if ($userRole === 'member')
        <div class="modal fade" id="modalCreate" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="modalCreateLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('consultations.store') }}" class="w-100">
                    @csrf
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="modalCreateLabel">Buat Konsultasi Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <input type="hidden" name="member_id" value="{{ $currentMemberId }}">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Layanan</label>
                                 @if (!empty($cartServiceIds))
                                 <small class="text-info d-block mb-1">
                                     <i class="bi bi-info-circle"></i> Layanan dari pilihan Anda di Catalog sudah otomatis dicentang.
                                </small>
                                @endif
                                <div class="p-2 border rounded-3 bg-light" style="max-height: 120px; overflow-y: auto;">
                                    @foreach ($services as $s)
                                        <div class="form-check">
                                             <input class="form-check-input" type="checkbox" name="services[]"
                                                value="{{ $s->id }}" id="service_{{ $s->id }}"
                                                {{ in_array($s->id, $cartServiceIds ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="service_{{ $s->id }}">
                                            {{ $s->service_name }} - Rp {{ number_format($s->price, 0, ',', '.') }}
                                         </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Dokter</label>
                                
                                <select name="doctor_id" id="doctorSelect" class="form-select" required onchange="showSchedule()" data-schedules="{{ json_encode($jadwalDokterArr ?? []) }}">
                                    <option value="">-- Pilih Dokter --</option>
                                    @foreach ($doctors as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            
                            <div id="scheduleInfoBox" class="alert alert-info py-2 d-none mb-3">
                                <small>
                                    <i class="bi bi-info-circle-fill me-1"></i> 
                                    <strong>Jadwal Praktik:</strong> <span id="scheduleText"></span>
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tanggal & Jam Konsultasi</label>
                                <input type="datetime-local" name="schedule" class="form-control" required>
                                <small class="text-muted mt-1 d-block" style="font-size: 0.8rem;">*Pilih hari dan jam yang sesuai dengan jadwal di atas.</small>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-semibold">Keluhan / Catatan Awal</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Tuliskan keluhan Anda saat ini..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0 py-3">
                            <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Mulai Konsultasi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <script>
            function showSchedule() {
                const select = document.getElementById('doctorSelect');
                const infoBox = document.getElementById('scheduleInfoBox');
                const textSpan = document.getElementById('scheduleText');
                const docId = select.value;

                const rawData = select.getAttribute('data-schedules');
                const doctorSchedules = rawData ? JSON.parse(rawData) : {};

                if (docId && doctorSchedules[docId] && doctorSchedules[docId] !== "") {
                    textSpan.innerText = doctorSchedules[docId];
                    infoBox.classList.remove('d-none');
                } else if (docId) {
                    textSpan.innerText = "Belum ada jadwal praktik terdaftar.";
                    infoBox.classList.remove('d-none');
                } else {
                    infoBox.classList.add('d-none');
                }
            }
        </script>
    @endif
@endsection