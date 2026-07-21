<h3>Update Article</h3>
<form method="POST" action="{{ route('articles.update', $data->id) }}">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="etitle">Title</label>
        <input type="text" class="form-control" id="etitle" name="title" aria-describedby="titleHelp"
            placeholder="Enter Article Title" value="{{ $data->title }}">
        <small id="titleHelp" class="form-text text-muted">Please write down the Article Title here.</small>
    </div>
    
    <br>

    <div class="form-group">
        <label for="econtent">Content</label>
        <textarea class="form-control" id="econtent" name="content" rows="5" 
            placeholder="Write your article content here...">{{ $data->content }}</textarea>
    </div>
    
    <br>

    <div class="form-group">
        <label for="estatus">Status</label>
        <select class="form-control" id="estatus" name="status">
            <option value="draft" {{ $data->status == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ $data->status == 'published' ? 'selected' : '' }}>Published</option>
            <option value="archived" {{ $data->status == 'archived' ? 'selected' : '' }}>Archived</option>
        </select>
    </div>
    
    <br>

    <button type="button" onClick="saveDataUpdate({{ $data->id }})" class="btn btn-primary">Submit</button>
</form>