@extends($layout)
@section('content')
@section('title', 'categories')
@section('sidebar-categories', 'active')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Categories</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Categories</li>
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
                            <h3 class="card-title">Category List</h3>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            @if (session('status'))
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    {{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                      
                            @if (session('error_duplicate'))
                                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                    <strong>Gagal!</strong> {{ session('error_duplicate') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                          
                            @can('delete-permission')
                                <button type="button" class="btn btn-warning mb-3" data-bs-toggle="modal"
                                    data-bs-target="#btnFormModal"> + New Category</button>
                            @endcan

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Show Image</th>
                                        <th>Category Name</th>
                                        <th>Number of Services</th>
                                        <th>List of Services</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($categories as $c)
                                        <tr id="tr_{{ $c->id }}">
                                            <td>{{ $c->id }}</td>
                                            <td>
                                                <button class="btn btn-primary btn-sm show-image"
                                                    data-id="{{ $c->id }}" data-name="{{ $c->category_name }}">
                                                    Show
                                                </button>
                                            </td>

                                            <td id="td_name_{{ $c->id }}">
                                                {{ $c->category_name }}
                                            </td>

                                            <td>{{ $c->services->count() }}</td>
                                            <td>
                                                @if ($c->services->isEmpty())
                                                    <span class="text-muted">No services</span>
                                                @else
                                                    <ul class="list-unstyled" style="margin-bottom:0;">
                                                        @foreach ($c->services as $s)
                                                            <li
                                                                class="mb-1 d-flex justify-content-between align-items-center">
                                                                <span>- {{ $s->service_name }}</span>
                                                                <button class="btn btn-info btn-sm show-service-detail"
                                                                    data-id="{{ $s->id }}">
                                                                    Detail
                                                                </button>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="#modalEditB" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                    onclick="getEditFormB({{ $c->id }})">
                                                    Edit
                                                </a>

                                                @can('delete-permission')
                                                    <a href="#" class="btn btn-danger btn-sm"
                                                        onclick="if(confirm('Are you sure to delete {{ $c->id }} - {{ $c->category_name }} ?')) deleteDataRemove({{ $c->id }}); return false;">
                                                        Delete
                                                    </a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No data available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                           
                            <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="imageModalTitle">Category Image</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img id="categoryImage" src="" class="img-fluid rounded"
                                                alt="Category Image" style="max-height: 350px;">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="modal fade" id="serviceDetailModal" tabindex="-1"
                                aria-labelledby="serviceDetailModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="serviceDetailModalLabel">Service Detail</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body" id="show_detail_services"></div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    function getEditFormB(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('categories.getEditFormB') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id
            },
            success: function(data) {
                $('#modalContentB').html(data.msg)
            }
        });
    }

    function saveDataUpdate(id) {
        var name = $('#ename').val();
        $.ajax({
            type: 'POST',
            url: '{{ route('categories.saveDataUpdate') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                'id': id,
                'name': name
            },
            success: function(data) {
                if (data.status == "oke") {
                    $('#td_name_' + id).html(name);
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
        })
    }

    function deleteDataRemove(id) {
        $.ajax({
            type: 'POST',
            url: '{{ route('categories.deleteData') }}',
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

    $(document).on('click', '.show-image', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        $.ajax({
            url: '/categories/' + id + '/image',
            type: 'GET',
            success: function(res) {
                $('#categoryImage').attr('src', '{{ asset('img/categories/') }}/' + res.image);
                $('#imageModalTitle').text('Image of ' + name);
                $('#imageModal').modal('show');
            },
            error: function() {
                alert('Gagal mengambil gambar.');
            }
        });
    });

    $(document).on('click', '.show-service-detail', function() {
        let id = $(this).data('id');
        $.ajax({
            url: '/services/' + id + '/detail',
            type: 'GET',
            success: function(res) {
                $('#show_detail_services').html(res.html);
                $('#serviceDetailModal').modal('show');
            },
            error: function() {
                alert('Gagal memuat detail layanan.');
            }
        });
    });
</script>
@endsection

@push('modals')
@can('delete-permission')
    <div class="modal fade" id="btnFormModal" tabindex="-1" role="basic" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ url('categories') }}">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Add New Category</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="category_name" class="form-label">Name of Category</label>
                            <input type="text" name="category_name" class="form-control" id="category_name"
                                placeholder="Enter name of category" required>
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

<div class="modal fade" id="modalEditB" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog modal-wide">
        <div class="modal-content">
            <div class="modal-body" id="modalContentB">
                <span class="text-muted">Loading...</span>
            </div>
        </div>
    </div>
</div>
@endpush
