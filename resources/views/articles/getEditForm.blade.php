<form method="POST" action="{{ route('articles.update', $data->id) }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text"
               class="form-control"
               id="title"
               name="title"
               value="{{ $data->title }}">
        <small class="form-text text-muted">
            Please write down Article Title here.
        </small>
    </div>

    <br>

    <div class="form-group">
        <label for="content">Content</label>
        <textarea class="form-control"
                  id="content"
                  name="content"
                  rows="5">{{ $data->content }}</textarea>
    </div>

    <br>

    <div class="form-group">
        <label for="status">Status</label>
        <select class="form-control" id="status" name="status">
            <option value="draft" {{ $data->status == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ $data->status == 'published' ? 'selected' : '' }}>Published</option>
            <option value="archived" {{ $data->status == 'archived' ? 'selected' : '' }}>Archived</option>
        </select>
    </div>

    <br>

    <button type="submit" class="btn btn-primary">
        Submit
    </button>
</form>