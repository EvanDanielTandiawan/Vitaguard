@extends($layout)
@section('title', 'Doctors')
@section('content')
@section('sidebar-doctors', 'active')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Doctors</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Doctors</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Doctor List</h3>

                                <a href="{{ route('doctors.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i>
                                    Tambah Dokter
                                </a>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Specialization</th>
                                            <th>Category</th>
                                            <th>Phone</th>
                                            <th>Bio</th>
                                            <th>Profile</th>
                                            @can('delete-permission')
                                                <th>Action</th>
                                            @endcan
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($doctors as $d)
                                            <tr id="tr_{{ $d->id }}">
                                                <td>{{ $d->id }}</td>
                                                <td>{{ $d->name }}</td>
                                                <td>{{ $d->specialization }}</td>
                                                <td>{{ $d->category->category_name }}</td>
                                                <td>{{ $d->phone }}</td>
                                                <td>{{ $d->bio }}</td>
                                                <td>
                                                    <a href="{{ route('doctors.show', $d->id) }}" class="btn btn-info btn-sm">
                                                        <i class="bi bi-person-badge"></i> View Profile
                                                    </a>
                                                </td>

                                                
                                                @can('delete-permission')
                                                    <td>
                                                        <a href="{{ route('doctors.edit', $d->id) }}"
                                                            class="btn btn-warning btn-sm">Edit</a>
                                                        <form action="{{ route('doctors.destroy', $d->id) }}" method="POST"
                                                            class="d-inline-block"
                                                            onsubmit="return confirm('Delete this doctor?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                        </form>
                                                    </td>
                                                @endcan
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ auth()->user()->can('delete-permission') ? 7 : 6 }}"
                                                    class="text-center">No data available</td>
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
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function deleteDataRemove(id) {
            $.ajax({
                type: 'POST',
                url: '{{ route('doctors.deleteData') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'id': id
                },
                success: function (data) {
                    if (data.status == "oke") {
                        $('#tr_' + id).remove();
                    }
                }
            });
        }
    </script>
@endsection