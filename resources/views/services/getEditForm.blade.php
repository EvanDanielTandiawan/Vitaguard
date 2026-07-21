<h3>Update Service</h3>

<form method="POST" action="{{ route('services.update', $data->id) }}">

    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Service Name</label>
        <input type="text" name="service_name" class="form-control" value="{{ $data->service_name }}">
    </div>

    <br>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $data->description }}</textarea>
    </div>

    <br>

    <div class="form-group">
        <label>Availability</label>

        <select name="availability" class="form-control">

            <option value="Available" {{ $data->availability == 'Available' ? 'selected' : '' }}>
                Available
            </option>

            <option value="Unavailable" {{ $data->availability == 'Unavailable' ? 'selected' : '' }}>
                Unavailable
            </option>

        </select>
    </div>

    <br>

    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" class="form-control" value="{{ $data->price }}">
    </div>

    <br>

    <div class="form-group">
        <label>Category</label>

        <select name="category_id" class="form-control">

            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $data->category_id == $c->id ? 'selected' : '' }}>
                    {{ $c->category_name }}
                </option>
            @endforeach

        </select>
    </div>

    <br>

    <button type="submit" class="btn btn-primary">
        Submit
    </button>

</form>