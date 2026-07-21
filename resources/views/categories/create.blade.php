@extends($layout)

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Create Category</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create</li>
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
                    <div class="card card-primary mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Form New Category</h3>
                        </div>
                        <form method="POST" action="{{ route('categories.store') }}">
                            @csrf

                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="name">Category Name</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="name" 
                                           name="category_name"
                                           placeholder="Enter Category Name" 
                                           required>
                                    <small class="form-text text-muted">
                                        Please write down Category Name here.
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection