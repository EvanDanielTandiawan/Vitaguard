@extends($layout)

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Create Article</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Articles</a></li>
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
                            <h3 class="card-title">Form New Article</h3>
                        </div>
                        <form method="POST" action="{{ route('articles.store') }}">
                            @csrf

                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="title" 
                                           name="title"
                                           placeholder="Enter Article Title" 
                                           required>
                                    <small class="form-text text-muted">
                                        Please write down the Article Title here. The slug will be generated automatically.
                                    </small>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="content">Content</label>
                                    <textarea class="form-control" 
                                              id="content" 
                                              name="content" 
                                              rows="6" 
                                              placeholder="Write your article content here..." 
                                              required></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                    <small class="form-text text-muted">
                                        Choose 'Published' to make it instantly visible.
                                    </small>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection