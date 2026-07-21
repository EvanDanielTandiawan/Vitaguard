@extends($layout ?? 'layouts.adminlte4')
@section('title', 'Edit Profile')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Profile</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Edit Profile</li>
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
                            <h3 class="card-title">Profile Information</h3>
                        </div>
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $user->name) }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $user->email) }}" required>
                                </div>

                                {{-- Field tambahan untuk member --}}
                                @if ($user->role === 'member' && isset($member))
                                    <div class="form-group mb-3">
                                        <label>Phone</label>
                                        <input type="text" name="phone" class="form-control"
                                            value="{{ old('phone', $member->phone) }}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Date of Birth</label>
                                        <input type="date" name="birth_date" class="form-control"
                                            value="{{ old('birth_date', $member->birth_date) }}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Address</label>
                                        <textarea name="address" class="form-control" rows="2">{{ old('address', $member->address) }}</textarea>
                                    </div>
                                @endif

                                {{-- Field tambahan untuk dokter --}}
                                @if ($user->role === 'dokter' && isset($doctor))
                                    <div class="form-group mb-3">
                                        <label>Phone</label>
                                        <input type="text" name="phone" class="form-control"
                                            value="{{ old('phone', $doctor->phone) }}">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Bio</label>
                                        <textarea name="bio" class="form-control" rows="3">{{ old('bio', $doctor->bio) }}</textarea>
                                    </div>
                                @endif

                                <hr>

                                <div class="form-group mb-3">
                                    <label>New Password <span class="text-muted">(leave blank to keep current)</span></label>
                                    <input type="password" name="password" class="form-control">
                                </div>

                                <div class="form-group mb-4">
                                    <label>Confirm New Password</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i> Save Changes
                                    </button>
                                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection