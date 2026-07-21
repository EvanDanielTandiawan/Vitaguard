@extends($layout)
@section('title', 'Detail Konsultasi')

@section('page_title') <i class="bi bi-info-circle me-2"></i>Detail Konsultasi @endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('consultations.index') }}">Konsultasi</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')

<div class="row g-4">
    {{-- Kolom kiri: Info Konsultasi + Chat History --}}
    <div class="col-lg-7">

        {{-- Info Konsultasi --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Informasi Konsultasi</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Member</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $consultation->member->name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Dokter</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $consultation->doctor->name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Spesialisasi</dt>
                    <dd class="col-sm-8">{{ $consultation->doctor->specialization ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Jadwal</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($consultation->schedule)->format('d M Y, H:i') }}</dd>

                    <dt class="col-sm-4 text-muted">Layanan</dt>
                    <dd class="col-sm-8">
                        @forelse ($consultation->services as $s)
                            <span class="badge bg-secondary me-1">{{ $s->service_name }}</span>
                        @empty
                            <span class="text-muted">-</span>
                        @endforelse
                    </dd>

                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8">
                        @php
                            $statusColor = match($consultation->status) {
                                'confirmed' => 'success',
                                'done'      => 'primary',
                                'cancelled' => 'danger',
                                default     => 'warning',
                            };
                        @endphp
                        <span class="badge bg-{{ $statusColor }} px-3 py-2">{{ ucfirst($consultation->status ?? 'pending') }}</span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Catatan</dt>
                    <dd class="col-sm-8">{{ $consultation->notes ?? '-' }}</dd>
                </dl>

                <div class="d-flex gap-2 mt-3 pt-3 border-top">
                    @if ($consultation->status !== 'cancelled')
                        <a href="{{ route('consultations.chat', $consultation->id) }}" class="btn btn-success btn-sm">
                            <i class="bi bi-chat-dots me-1"></i> Buka Chat
                        </a>
                    @endif
                    <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

      
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0"><i class="bi bi-chat-square-text me-2 text-primary"></i>Riwayat Percakapan</h5>
            </div>
            <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                @forelse ($consultation->messages as $msg)
                    @php $isMine = $msg->user_id === auth()->id(); @endphp
                    <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                        <div style="max-width: 75%;">
                            <small class="text-muted d-block {{ $isMine ? 'text-end' : '' }} mb-1">
                                {{ $msg->user->name ?? '-' }} ({{ ucfirst($msg->sender_role) }})
                            </small>
                            <div class="p-2 px-3 rounded-3 {{ $isMine ? 'bg-primary text-white' : 'bg-light border' }}">
                                {{ $msg->message }}
                            </div>
                            <small class="text-muted d-block {{ $isMine ? 'text-end' : '' }} mt-1">
                                {{ $msg->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-chat-square-dots fs-3 d-block mb-2"></i>
                        Belum ada percakapan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

  
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    @if (auth()->user()->role === 'dokter')
                        Riwayat — {{ $consultation->member->name ?? '' }}
                    @else
                        Riwayat Konsultasi Saya
                    @endif
                </h5>
            </div>
            <div class="card-body p-0">
                @if ($pastConsultations->isEmpty())
                    <p class="text-muted text-center py-4">Tidak ada riwayat lain.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($pastConsultations as $past)
                            @php
                                $c = match($past->status) {
                                    'confirmed' => 'success',
                                    'done'      => 'primary',
                                    'cancelled' => 'danger',
                                    default     => 'warning',
                                };
                            @endphp
                            <a href="{{ route('consultations.show', $past->id) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        @if (auth()->user()->role === 'member')
                                            <strong class="d-block">{{ $past->doctor->name ?? '-' }}</strong>
                                            <small class="text-muted">{{ $past->doctor->specialization ?? '' }}</small>
                                        @else
                                            <strong class="d-block">{{ $past->member->name ?? '-' }}</strong>
                                        @endif
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-calendar me-1"></i>{{ \Carbon\Carbon::parse($past->schedule)->format('d M Y') }}
                                        </small>
                                        <div class="mt-1">
                                            @foreach ($past->services as $s)
                                                <span class="badge bg-secondary me-1" style="font-size:.7rem;">{{ $s->service_name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <span class="badge bg-{{ $c }} ms-2">{{ ucfirst($past->status) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection