<h3>Update Consultation</h3>

<form method="POST" action="{{ route('consultations.update', $data->id) }}">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Schedule</label>

        <input type="datetime-local" id="eschedule" class="form-control"
            value="{{ date('Y-m-d\TH:i', strtotime($data->schedule)) }}">
    </div>
    <br>
    <div class="form-group">
        <label>Status</label>

        <select id="estatus" class="form-control">

            <option value="pending" {{ $data->status == 'pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="confirmed" {{ $data->status == 'confirmed' ? 'selected' : '' }}>
                Confirmed
            </option>

            <option value="done" {{ $data->status == 'done' ? 'selected' : '' }}>
                Done
            </option>

            <option value="cancelled" {{ $data->status == 'cancelled' ? 'selected' : '' }}>
                Cancelled
            </option>

        </select>
    </div>
    <br>
    <div class="form-group">
        <label>Notes</label>
        <textarea id="enotes" class="form-control">{{ $data->notes }}</textarea>
    </div>
    <br>
    <button type="button" class="btn btn-primary" onclick="saveDataUpdate({{ $data->id }})">
        Submit
    </button>
</form>