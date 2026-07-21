@extends($layout)
@section('title', 'Book Consultation')
@section('sidebar-consultations', 'active')

    @section('content')
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Book Consultation</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('consultations.index') }}">Consultations</a></li>
                            <li class="breadcrumb-item active">Book</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-7">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">New Consultation Booking</h3>
                            </div>
                            <div class="card-body">

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if (session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif

                                <form method="POST" action="{{ route('consultations.store') }}">
                                    @csrf

                                  
                                    @can('delete-permission')
                                        <div class="form-group mb-3">
                                            <label>Select Member</label>
                                            <select name="member_id" class="form-control" required>
                                                <option value="">-- Choose Member --</option>
                                                @foreach($members as $m)
                                                    <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                                                        {{ $m->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endcan

                                    <div class="form-group mb-3">
                                        <label>Select Doctor</label>
                                        <select name="doctor_id" class="form-control" required>
                                            <option value="">-- Choose Doctor --</option>
                                            @foreach($doctors as $d)
                                                <option value="{{ $d->id }}" {{ old('doctor_id') == $d->id ? 'selected' : '' }}>
                                                    {{ $d->name }} — {{ $d->specialization }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Schedule Date & Time</label>
                                        <select name="doctor_schedule_id" id="doctor_schedule_id" class="form-control" required
                                            disabled>
                                            <option value="">-- Choose Doctor First --</option>
                                        </select>
                                        <input type="hidden" name="schedule" id="schedule" value="{{ old('schedule') }}">
                                        <small class="text-muted">Jadwal terdekat akan otomatis dipilihkan sesuai slot yang
                                            tersedia.</small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Select Services</label>
                                        <small class="text-muted d-block mb-1">Hold Ctrl / Cmd to select multiple</small>
                                        @if (!empty($cartServiceIds))
                                            <small class="text-info d-block mb-1">
                                                <i class="bi bi-info-circle"></i> Layanan dari pilihan Anda di Catalog sudah
                                                otomatis dicentang.
                                            </small>
                                        @endif
                                        <select name="services[]" id="services" class="form-control" multiple
                                            style="height: 130px;" required>
                                            @foreach($services as $s)
                                                <option value="{{ $s->id }}" {{ in_array($s->id, old('services', $cartServiceIds ?? [])) ? 'selected' : '' }}>
                                                    {{ $s->service_name }} — Rp {{ number_format($s->price, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label>Notes <span class="text-muted">(optional)</span></label>
                                        <textarea name="notes" class="form-control" rows="3"
                                            placeholder="Describe your complaint or question...">{{ old('notes') }}</textarea>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-calendar-check me-1"></i> Book Now
                                        </button>
                                        <a href="{{ route('consultations.index') }}" class="btn btn-secondary">
                                            Cancel
                                        </a>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('js')
        <script>
            function nextDateForDay(dayOfWeek) {
                var today = new Date();
                var todayDow = today.getDay();
                var diff = dayOfWeek - todayDow;
                if (diff < 0) {
                    diff = diff + 7;
                }
                var result = new Date(today);
                result.setDate(today.getDate() + diff);
                return result;
            }

            function pad(number) {
                return number < 10 ? '0' + number : number;
            }

            function toDatetimeLocalValue(date, timeStr) {
                var parts = timeStr.split(':');
                var yyyy = date.getFullYear();
                var mm = pad(date.getMonth() + 1);
                var dd = pad(date.getDate());
                return yyyy + '-' + mm + '-' + dd + 'T' + parts[0] + ':' + parts[1];
            }

            function loadDoctorSchedules(doctorId) {
                $('#doctor_schedule_id').html('<option value="">Memuat jadwal...</option>');
                $('#doctor_schedule_id').prop('disabled', true);
                $('#schedule').val('');

                if (!doctorId) {
                    $('#doctor_schedule_id').html('<option value="">-- Choose Doctor First --</option>');
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: '/ajax/doctors/' + doctorId + '/schedules',
                    success: function (data) {
                        if (data.status != 'oke' || data.schedules.length == 0) {
                            $('#doctor_schedule_id').html('<option value="">Dokter ini belum memiliki jadwal aktif</option>');
                            return;
                        }

                        var options = '<option value="">-- Pilih Jadwal --</option>';
                        $.each(data.schedules, function (index, s) {
                            var nextDate = nextDateForDay(s.day_of_week);
                            var value = toDatetimeLocalValue(nextDate, s.start_time);
                            var label = s.day_name + ', ' + s.start_time + ' - ' + s.end_time +
                                ' (mulai ' + nextDate.toLocaleDateString('id-ID') + ')';
                            options += '<option value="' + value + '">' + label + '</option>';
                        });

                        $('#doctor_schedule_id').html(options);
                        $('#doctor_schedule_id').prop('disabled', false);
                    }
                });
            }

            $('select[name="doctor_id"]').on('change', function () {
                loadDoctorSchedules($(this).val());
            });

            $('#doctor_schedule_id').on('change', function () {
                $('#schedule').val($(this).val());
            });
        </script>
    @endpush
@endsection