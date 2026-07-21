<h3>Update Doctor</h3>

<form method="POST" action="{{ route('doctors.update', $data->id) }}">

    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $data->name }}">
    </div>
    <br>
    <div class="form-group">
        <label>Specialization</label>
        <input type="text" name="specialization" class="form-control" value="{{ $data->specialization }}">
    </div>
    <br>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ $data->phone }}">
    </div>
    <br>
    <div class="form-group">
        <label>Bio</label>
        <textarea name="bio" class="form-control">{{ $data->bio }}</textarea>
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