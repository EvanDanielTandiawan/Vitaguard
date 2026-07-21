@extends($layout)

@section('title', 'Create Doctor')

@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">
                        <i class="bi bi-person-plus-fill"></i>
                        Create Doctor
                    </h3>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('doctors.index') }}">Doctors</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Create
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <h6><i class="bi bi-exclamation-triangle-fill"></i> Validation Error</h6>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('doctors.store') }}" method="POST">

                @csrf

                <div class="row">


                    <div class="col-lg-5">

                        <div class="card card-primary shadow-sm">

                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-person-circle"></i>
                                    Doctor Account Information
                                </h3>
                            </div>

                            <div class="card-body">

                                <div class="mb-3">
                                    <label class="form-label">Email Login</label>

                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                        placeholder="doctor@vitaguard.com" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>

                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Confirm Password</label>

                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>

                            </div>

                        </div>

                    </div>



                    <div class="col-lg-7">

                        <div class="card card-success shadow-sm">

                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-heart-pulse-fill"></i>
                                    Doctor Information
                                </h3>
                            </div>

                            <div class="card-body">

                                <div class="mb-3">
                                    <label class="form-label">Doctor Name</label>

                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Specialization</label>

                                    <input type="text" name="specialization" class="form-control"
                                        value="{{ old('specialization') }}" placeholder="Cardiologist" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category</label>

                                    <select name="category_id" class="form-select" required>

                                        <option value="">-- Select Category --</option>

                                        @foreach($categories as $category)

                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                                {{ $category->category_name }}

                                            </option>

                                        @endforeach

                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>

                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Doctor Biography</label>

                                    <textarea name="bio" rows="5" class="form-control">{{ old('bio') }}</textarea>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="card">

                    <div class="card-body text-end">

                        <a href="{{ route('doctors.index') }}" class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>

                            Back

                        </a>

                        <button type="reset" class="btn btn-warning">

                            <i class="bi bi-arrow-clockwise"></i>

                            Reset

                        </button>

                        <button type="submit" class="btn btn-primary">

                            <i class="bi bi-check-circle"></i>

                            Save Doctor

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

@endsection