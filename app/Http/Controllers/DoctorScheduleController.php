<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorScheduleController extends Controller
{
    protected array $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];

    public function index(Request $request)
    {
       

        $user = Auth::user();
        $doctors = Doctor::orderBy('name')->get();

        if (strtolower($user->role) === 'dokter') {
            $doctorData = Doctor::where('user_id', $user->id)->first();
            $selectedDoctorId = $doctorData ? $doctorData->id : null;
        } else {
            $selectedDoctorId = $request->input('doctor_id');
        }

        $schedules = DoctorSchedule::with('doctor')
            ->when($selectedDoctorId, fn($q) => $q->where('doctor_id', $selectedDoctorId))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('doctor-schedules.index', [
            'doctors' => $doctors,
            'schedules' => $schedules,
            'selectedDoctorId' => $selectedDoctorId,
            'days' => $this->days,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (strtolower($user->role) === 'dokter') {
            $doctorData = Doctor::where('user_id', $user->id)->first();
            if (!$doctorData) {
                return back()->with('error', 'Data dokter Anda tidak ditemukan di sistem.');
            }  
            $request->merge(['doctor_id' => $doctorData->id]);
        } else {
            $this->authorize('delete-permission');
        }

        $validated = $request->validate([
            'doctor_id'   => 'required|exists:doctors,id',
            'day_of_week' => 'required|integer|between:0,6',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
        ]);

        $overlap = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q2) use ($validated) {
                        $q2->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })->exists();

        if ($overlap) {
            return back()->withInput()->with('error', 'Jadwal bentrok dengan jadwal dokter yang sudah ada di hari yang sama.');
        }

        DoctorSchedule::create($validated + ['is_active' => true]);

        return redirect()->route('doctor-schedules.index', ['doctor_id' => $validated['doctor_id']])
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function edit(DoctorSchedule $doctorSchedule)
    {
        $user = Auth::user();

        if (strtolower($user->role) === 'dokter') {
            $doctorData = Doctor::where('user_id', $user->id)->first();
            if (!$doctorData || $doctorSchedule->doctor_id !== $doctorData->id) {
                abort(403, 'Anda tidak memiliki akses untuk mengubah jadwal dokter lain.');
            }
        } else {
            $this->authorize('delete-permission');
        }

        return view('doctor-schedules.edit', [
            'schedule' => $doctorSchedule,
            'doctors'  => Doctor::orderBy('name')->get(),
            'days'     => $this->days,
        ]);
    }

    public function update(Request $request, DoctorSchedule $doctorSchedule)
    {
        $user = Auth::user();

        if (strtolower($user->role) === 'dokter') {
            $doctorData = Doctor::where('user_id', $user->id)->first();
            if (!$doctorData || $doctorSchedule->doctor_id !== $doctorData->id) {
                abort(403, 'Anda tidak memiliki akses untuk mengubah jadwal dokter lain.');
            }
        } else {
            $this->authorize('delete-permission');
        }

        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'is_active'   => 'nullable|boolean',
        ]);

        $newStart = $validated['start_time'];
        $newEnd = $validated['end_time'];

        $overlap = DoctorSchedule::where('doctor_id', $doctorSchedule->doctor_id)
            ->where('id', '!=', $doctorSchedule->id)
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($newStart, $newEnd) {
                $q->where(function ($query) use ($newStart, $newEnd) {
                    $query->where('start_time', '<', $newEnd)
                        ->where('end_time', '>', $newStart);
                });
            })->exists();

        if ($overlap) {
            return back()->withInput()->with('error', 'Jadwal bentrok dengan jadwal dokter yang sudah ada di hari yang sama.');
        }

        $doctorSchedule->update([
            'day_of_week' => $validated['day_of_week'],
            'start_time'  => $validated['start_time'],
            'end_time'    => $validated['end_time'],
            'is_active'   => $request->has('is_active') ? $request->boolean('is_active') : $doctorSchedule->is_active,
        ]);

        return redirect()->route('doctor-schedules.index', ['doctor_id' => $doctorSchedule->doctor_id])
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(DoctorSchedule $doctorSchedule)
    {
        $user = Auth::user();

        if (strtolower($user->role) === 'dokter') {
            $doctorData = Doctor::where('user_id', $user->id)->first();
            if (!$doctorData || $doctorSchedule->doctor_id !== $doctorData->id) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus jadwal dokter lain.');
            }
        } else {
            $this->authorize('delete-permission');
        }

        $doctorId = $doctorSchedule->doctor_id;
        $doctorSchedule->delete();

        return redirect()->route('doctor-schedules.index', ['doctor_id' => $doctorId])
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }

    public function getAvailableSchedules(Doctor $doctor)
    {
        $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'status' => 'oke',
            'schedules' => $schedules->map(function ($s) {
                return [
                    'id'         => $s->id,
                    'day_of_week' => $s->day_of_week,
                    'day_name'   => $s->day_name,
                    'start_time' => substr($s->start_time, 0, 5),
                    'end_time'   => substr($s->end_time, 0, 5),
                ];
            }),
        ]);
    }
}
