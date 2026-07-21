@extends('layouts.eshop')
@section('title', 'Pilihan Layanan - My Health')

@section('content')
    <div class="row justify-content-center mb-4">
        <h2 class="text-center display-4">Pilihan Layanan</h2>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if (count($cart) > 0)
        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Jumlah Sesi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $i => $r)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $r['service']->service_name }}</strong></td>
                            <td>{{ $r['service']->category->category_name ?? '-' }}</td>
                            <td>Rp {{ number_format($r['service']->price, 0, ',', '.') }}</td>
                            <td>{{ $r['quantity'] }}</td>
                            <td>
                                <a class="btn btn-warning btn-sm me-1" href="{{ route('catalog.detail', $r['id']) }}">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <form action="{{ route('service-selection.delete', $r['id']) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        <i class="bi bi-trash"></i> Batalkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

      
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white fw-bold">
                <i class="bi bi-clipboard2-pulse"></i> Konfirmasi & Jadwalkan Konsultasi
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('checkout') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="doctor_id" class="form-label fw-bold">Pilih Dokter</label>
                        <select name="doctor_id" id="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}"
                                    {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->name }} — {{ $doctor->specialization ?? 'Umum' }}
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="doctor_schedule_id" class="form-label fw-bold">Jadwal Konsultasi</label>
                        <select name="doctor_schedule_id" id="doctor_schedule_id"
                            class="form-select @error('schedule') is-invalid @enderror" required disabled>
                            <option value="">-- Pilih Dokter Terlebih Dahulu --</option>
                        </select>
                        <input type="hidden" name="schedule" id="schedule" value="{{ old('schedule') }}" />
                        <small class="text-muted">Jadwal terdekat akan otomatis dipilihkan sesuai slot yang
                            tersedia.</small>
                        @error('schedule')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-bold">Catatan (opsional)</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Tulis keluhan atau catatan tambahan...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-circle"></i> Konfirmasi Booking
                    </button>
                    <a href="{{ route('catalog') }}" class="btn btn-outline-secondary ms-2">
                        <i class="bi bi-arrow-left"></i> Lanjut Pilih Layanan
                    </a>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-info" role="alert">
            <i class="bi bi-clipboard2-x"></i> Belum ada layanan yang dipilih.
            <a href="{{ route('catalog') }}" class="alert-link ms-2">Lihat Katalog Layanan</a>
        </div>
    @endif

@endsection


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            $('#doctor_schedule_id').html('<option value="">-- Pilih Dokter Terlebih Dahulu --</option>');
            return;
        }

        $.ajax({
            type: 'GET',
            url: '/ajax/doctors/' + doctorId + '/schedules',
            success: function(data) {
                if (data.status != 'oke' || data.schedules.length == 0) {
                    $('#doctor_schedule_id').html(
                        '<option value="">Dokter ini belum memiliki jadwal aktif</option>');
                    return;
                }

                var options = '<option value="">-- Pilih Jadwal --</option>';
                $.each(data.schedules, function(index, s) {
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

    $(document).ready(function() {
        $('#doctor_id').on('change', function() {
            loadDoctorSchedules($(this).val());
        });

        $('#doctor_schedule_id').on('change', function() {
            $('#schedule').val($(this).val());
        });

       
        if ($('#doctor_id').val()) {
            loadDoctorSchedules($('#doctor_id').val());
        }
    });
</script>
