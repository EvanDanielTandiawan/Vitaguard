@extends($layout)
@section('title', 'Members')
@section("content")
@section('sidebar-members', 'active')

    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Members</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Members</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->
    <div class="container">
        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Member List</h3>
                                @can('delete-permission')
                                    <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm">Add Member</a>
                                @endcan
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Birth Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($members as $m)
                                            <tr id="tr_{{ $m->id }}">
                                                <td>{{ $m->id }}</td>
                                                <td>{{ $m->name }}</td>
                                                <td>{{ $m->email }}</td>
                                                <td>{{ $m->phone }}</td>
                                                <td>{{ $m->birth_date }}</td>
                                                @can('delete-permission')
                                                    <td>
                                                        <a href="{{ route('members.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                                        <form action="{{ route('members.destroy', $m->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this member?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                        </form>
                                                    </td>
                                                @endcan
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No data available</td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </div>
@endsection