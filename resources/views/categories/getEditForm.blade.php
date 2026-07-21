<form method="POST" action="{{ route('categories.update', $data->id) }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Name</label>

        <input type="text"
               class="form-control"
               id="name"
               name="category_name"
               value="{{ $data->category_name }}">

        <small class="form-text text-muted">
            Please write down Category Name here.
        </small>
    </div>

    <br>

    <button type="submit" class="btn btn-primary">
        Submit
    </button>
</form>