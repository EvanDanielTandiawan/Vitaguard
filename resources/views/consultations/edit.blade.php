@extends($layout)
@section('title', 'Edit Consultation')
@section('sidebar-consultations', 'active')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Consultation</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('consultations.index') }}">Consultations</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Edit Consultation #{{ $consultation->id }}</h3>
                        </div>
                        <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            
                            <div class="mb-3 p-3 bg-light rounded">
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <small class="text-muted d-block">Member</small>
                                        <strong>{{ $consultation->member->name ?? '-' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted d-block">Doctor</small>
                                        <strong>{{ $consultation->doctor->name ?? '-' }}</strong>
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('consultations.update', $consultation->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label class="form-label">Schedule Date & Time</label>
                                    <input type="datetime-local"
                                        name="schedule"
                                        class="form-control @error('schedule') is-invalid @enderror"
                                        value="{{ old('schedule', \Carbon\Carbon::parse($consultation->schedule)->format('Y-m-d\TH:i')) }}"
                                        required>
                                    @error('schedule')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="pending"   {{ old('status', $consultation->status) === 'pending'   ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ old('status', $consultation->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="done"      {{ old('status', $consultation->status) === 'done'      ? 'selected' : '' }}>Done</option>
                                        <option value="cancelled" {{ old('status', $consultation->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label class="form-label">Notes <span class="text-muted">(optional)</span></label>
                                    <textarea name="notes"
                                        class="form-control @error('notes') is-invalid @enderror"
                                        rows="3"
                                        placeholder="Add notes here...">{{ old('notes', $consultation->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-1"></i> Update
                                    </button>
                                    <a href="{{ route('consultations.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection