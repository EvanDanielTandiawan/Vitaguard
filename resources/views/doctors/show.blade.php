@extends($layout)
@section('title', 'Doctor Profile')
@section('sidebar-doctors', 'active')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Doctor Profile</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('doctors.index') }}">Doctors</a></li>
                        <li class="breadcrumb-item active">Profile</li>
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
                        <div class="card-body text-center py-4">

                           
                            <div class="mb-3">
                                <span style="font-size: 5rem;">
                                    <i class="bi bi-person-circle text-success"></i>
                                </span>
                            </div>

                            <h3 class="fw-bold mb-1">{{ $doctor->name }}</h3>
                            <span class="badge bg-success mb-3">{{ $doctor->specialization }}</span>

                            <hr>

                            <table class="table table-borderless text-start">
                                <tr>
                                    <th width="140"><i class="bi bi-folder me-1"></i> Category</th>
                                    <td>{{ $doctor->category->category_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-telephone me-1"></i> Phone</th>
                                    <td>{{ $doctor->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-envelope me-1"></i> Email</th>
                                    <td>{{ $doctor->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="bi bi-journal-text me-1"></i> Bio</th>
                                    <td>{{ $doctor->bio ?? '-' }}</td>
                                </tr>
                            </table>

                            <hr>

                            <a href="{{ route('doctors.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Doctors
                            </a>

                            @can('delete-permission')
                                <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning ms-2">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            @endcan

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection