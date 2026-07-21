@extends($layout)

@section('content')
    <div class="container mt-4">
        <h2>Edit Service</h2>

        @if (session('error_duplicate'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i> Gagal Menyimpan!</strong>
                {{ session('error_duplicate') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form method="POST" action="{{ route('services.update', $service->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="service_name" class="form-label">Service Name</label>
                <input type="text" class="form-control" id="service_name" name="service_name"
                    placeholder="Enter Service Name" value="{{ $service->service_name }}" required>
                <small class="form-text text-muted">Please write down Service Name here.</small>
            </div>

            <div class="form-group mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" placeholder="Enter Description" required>{{ $service->description }}</textarea>
                <small class="form-text text-muted">Please write down Description here.</small>
            </div>

            <div class="form-group mb-3">
                <label for="availability" class="form-label">Availability</label>
                <input type="text" class="form-control" id="availability" name="availability"
                    placeholder="Enter Availability example (08:00 - 20:00)" value="{{ $service->availability }}" required>
                <small class="form-text text-muted">Please write down Availability here.</small>
            </div>

            <div class="form-group mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" name="price" placeholder="Enter Price"
                    value="{{ $service->price }}" required>
                <small class="form-text text-muted">Please write down Price here.</small>
            </div>

            <div class="form-group mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" {{ $service->category_id == $c->id ? 'selected' : '' }}>
                            {{ $c->category_name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Please select Category here.</small>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
