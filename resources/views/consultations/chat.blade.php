@php
    $userRole = strtolower(auth()->user()->role);
    $isLayoutEshop = $layout === 'layouts.eshop' || $userRole === 'member';
@endphp

@extends($layout)
@section('title', 'Chat Konsultasi')

@section('page_title') <i class="bi bi-chat-dots me-2"></i>Chat Konsultasi @endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('consultations.index') }}">Konsultasi</a></li>
    <li class="breadcrumb-item active">Chat</li>
@endsection

@section('content')
  
    <div class="{{ $isLayoutEshop ? 'container py-5' : '' }}">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-2">
                                    <i class="bi bi-person-badge text-primary fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">
                                        {{ $userRole === 'dokter' ? $consultation->member->name ?? 'Pasien' : $consultation->doctor->name ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        @if ($userRole !== 'dokter')
                                            {{ $consultation->doctor->specialization ?? '' }} &nbsp;|&nbsp;
                                        @endif
                                        <i class="bi bi-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($consultation->schedule)->format('d M Y, H:i') }}
                                    </small>
                                </div>
                            </div>
                            @php
                                $statusColor = match ($consultation->status) {
                                    'confirmed' => 'success',
                                    'done' => 'primary',
                                    'cancelled' => 'danger',
                                    'pending' => 'warning',
                                    default => 'warning',
                                };
                            @endphp
                            <span class="badge bg-{{ $statusColor }} px-3 py-2 fs-6">
                                {{ ucfirst($consultation->status ?? 'pending') }}
                            </span>
                        </div>
                    </div>
                </div>

             
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0"><i class="bi bi-chat-text me-2 text-primary"></i>Pesan</h5>
                    </div>
                    <div class="card-body" style="height: 420px; overflow-y: auto; background: #f8f9fa;" id="chatBox">

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        @forelse ($consultation->messages as $msg)
                            @php $isMine = $msg->user_id === auth()->id(); @endphp
                            <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                <div style="max-width: 70%;">
                                    <small class="text-muted d-block {{ $isMine ? 'text-end' : '' }} mb-1">
                                        {{ $msg->user->name ?? '-' }} &bull; {{ ucfirst($msg->sender_role) }}
                                    </small>
                                    <div
                                        class="p-3 rounded-3 shadow-sm {{ $isMine ? 'bg-primary text-white' : 'bg-white border' }}">
                                        {{ $msg->message }}
                                    </div>
                                    <small class="text-muted d-block {{ $isMine ? 'text-end' : '' }} mt-1">
                                        {{ $msg->created_at->format('d M Y, H:i') }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-chat-square-dots fs-1 d-block mb-2 text-primary opacity-25"></i>
                                <p>Belum ada pesan. Mulai konsultasi!</p>
                            </div>
                        @endforelse
                    </div>

            
                    @if ($consultation->status === 'done' || $consultation->status === 'cancelled')
                        <div class="card-footer bg-light text-center text-muted py-3">
                            <i class="bi bi-lock me-1"></i> Konsultasi telah ditutup.
                        </div>
                    @elseif ($userRole === 'admin')
                        <div class="card-footer bg-light text-center text-secondary py-3">
                            <i class="bi bi-eye me-1"></i> Anda berada dalam mode <b>View-Only</b>. Admin tidak dapat membalas pesan.
                        </div>
                    @else
                        <div class="card-footer bg-white border-top p-3">
                            <form method="POST" action="{{ route('consultations.sendMessage', $consultation->id) }}">
                                @csrf
                                <div class="d-flex gap-2">
                                    <input type="text" name="message" class="form-control" placeholder="Tulis pesan..."
                                        required autofocus value="{{ old('message') }}">
                                    <button type="submit" class="btn btn-primary px-3">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </div>
                                @error('message')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </form>
                        </div>
                    @endif
                </div>

        
                <div class="d-flex gap-2 flex-wrap mb-4">
                    @if (in_array($userRole, ['dokter', 'admin']) && $consultation->status === 'confirmed')
                        <form method="POST" action="{{ route('consultations.close', $consultation->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Tutup konsultasi ini?')">
                                <i class="bi bi-x-circle me-1"></i> Tutup Konsultasi
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('consultations.show', $consultation->id) }}" class="btn btn-outline-info">
                        <i class="bi bi-info-circle me-1"></i> Detail
                    </a>
                    <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const chatBox = document.getElementById('chatBox');
        if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
    </script>
@endsection