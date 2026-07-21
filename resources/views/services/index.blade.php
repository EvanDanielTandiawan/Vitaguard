@extends($layout)
@section('content')
@section('title', 'services')
@section('sidebar-service', 'active')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Services</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Services</li>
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
                        <div class="card-header">
                            <h3 class="card-title">Service List</h3>
                        </div>
                        <div class="card-body">
                            
                            @if (session('error_duplicate'))
                                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                    <strong>Gagal!</strong> {{ session('error_duplicate') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                          
                            @can('delete-permission')
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#btnFormModal">
                                    + New Service
                                </button>
                            @endcan

                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Service Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Availability</th>
                                        <th>Description</th>
                                        @can('delete-permission')
                                            <th>Action</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($services as $s)
                                        <tr id="tr_{{ $s->id }}">
                                            <td>{{ $s->id }}</td>
                                            <td id="td_service_name_{{ $s->id }}">{{ $s->service_name }}</td>
                                            <td id="td_category_{{ $s->id }}">
                                                {{ $s->category->category_name }}
                                            </td>
                                            <td id="td_price_{{ $s->id }}">
                                                Rp {{ number_format($s->price, 0, ',', '.') }}
                                            </td>
                                            <td id="td_availability_{{ $s->id }}">
                                                {{ $s->availability }}
                                            </td>
                                            <td id="td_description_{{ $s->id }}">
                                                {{ $s->description }}
                                            </td>

                                          
                                            @can('delete-permission')
                                                <td>
                                                    <a href="#modalEditB" class="btn btn-warning btn-sm"
                                                        data-bs-toggle="modal"
                                                        onclick="getEditFormBService({{ $s->id }})">
                                                        Edit
                                                    </a>
                                                    <a href="#" class="btn btn-danger btn-sm"
                                                        onclick="if(confirm('Delete this service?')) deleteDataRemoveService({{ $s->id }})">
                                                        Delete
                                                    </a>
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
    function getEditFormService(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('services.getEditForm') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id
            },
            success: function(data) {
                $('#modalContent').html(data.msg);
            }
        });
    }

    function saveDataUpdateService(id) {
        var name = $('#ename').val();
        var description = $('#edescription').val();
        var availability = $('#eavailability').val();
        var price = $('#eprice').val();
        var category_id = $('#ecategory').val();
        var category_name = $('#ecategory option:selected').text();

        $.ajax({
            type: 'POST',
            url: '{{ route('services.saveDataUpdate') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id,
                'service_name': name, 
                'description': description,
                'availability': availability,
                'price': price,
                'category_id': category_id
            },
            success: function(data) {
                if (data.status == "oke") {
                    $('#td_service_name_' + id).html(name);
                    $('#td_description_' + id).html(description);
                    $('#td_availability_' + id).html(availability);
                    $('#td_price_' + id).html('Rp ' + Number(price).toLocaleString('id-ID'));
                    $('#td_category_' + id).html(category_name);

                    var modal = bootstrap.Modal.getInstance(document.getElementById('modalEditB'));
                    modal.hide();
                }
            },
            error: function(xhr) {
                
                if (xhr.status === 422 && xhr.responseJSON) {
                    alert(xhr.responseJSON.message);
                } else {
                    alert('Terjadi kesalahan sistem.');
                }
            }
        });
    }

    function getEditFormBService(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('services.getEditFormB') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id
            },
            success: function(data) {
                $('#modalContentB').html(data.msg);
            }
        });
    }

    function deleteDataRemoveService(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('services.deleteData') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id
            },
            success: function(data) {
                if (data.status == "oke") {
                    $('#tr_' + id).remove();
                }
            }
        });
    }
</script>
@endsection

@push('modals')
@can('delete-permission')
    <div class="modal fade" id="btnFormModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('services.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Add New Service</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Service Name</label>
                            <input type="text" name="service_name" class="form-control" required>
                        </div>
                        <br>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <br>
                        <div class="form-group">
                            <label>Availability</label>
                            <select name="availability" class="form-control" required>
                                <option value="Available">Available</option>
                                <option value="Unavailable">Unavailable</option>
                            </select>
                        </div>
                        <br>
                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" required min="0">
                        </div>
                        <br>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

<div class="modal fade" id="modalEditB">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body" id="modalContentB"></div>
        </div>
    </div>
</div>
@endpush
