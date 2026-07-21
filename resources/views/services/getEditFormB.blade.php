<h3>Update Service</h3>

<div class="form-group">
    <label>Service Name</label>
    <input type="text" id="ename" class="form-control" value="{{ $data->service_name }}">
</div>

<br>

<div class="form-group">
    <label>Description</label>
    <textarea id="edescription" class="form-control">{{ $data->description }}</textarea>
</div>

<br>

<div class="form-group">
    <label>Availability</label>

    <select id="eavailability" class="form-control">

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
    <input type="number" id="eprice" class="form-control" value="{{ $data->price }}">
</div>

<br>

<div class="form-group">
    <label>Category</label>

    <select id="ecategory" class="form-control">

        @foreach($categories as $c)

            <option value="{{ $c->id }}" {{ $data->category_id == $c->id ? 'selected' : '' }}>
                {{ $c->category_name }}
            </option>

        @endforeach

    </select>
</div>

<br>

<button type="button" class="btn btn-primary" onclick="saveDataUpdateService({{ $data->id }})">
    Submit
</button>