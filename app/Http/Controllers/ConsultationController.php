<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Member;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\ConsultationMessage;

class ConsultationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function authorizeOwnership(Consultation $consultation)
    {
        $user = auth()->user();

        $isAdmin = Gate::allows('delete-permission') || $user->role === 'admin';

        $member = null;
        $doctor = null;

        if (Gate::allows('member') || $user->role === 'member') {
            $member = Member::where('user_id', $user->id)->first()
                ?? Member::where('email', $user->email)->first();
        }

        if (Gate::allows('dokter') || $user->role === 'dokter') {
            $doctor = Doctor::where('user_id', $user->id)->first()
                ?? Doctor::where('email', $user->email)->first()
                ?? Doctor::where('name', $user->name)->first();
        }

        if (!$isAdmin) {
            if ($doctor) {
                if ($doctor->id != $consultation->doctor_id) {
                    abort(403, 'Unauthorized action.');
                }
            } else {
                if (!$member || $member->id != $consultation->member_id) {
                    abort(403, 'Unauthorized action.');
                }
            }
        }
    }

    public function index()
    {
        $user   = auth()->user();
        $layout = $user->role === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        $cartServiceIds = collect(session('cart', []))->pluck('id')->all();

        $members = Member::all();
        $doctors = Doctor::with(['schedules' => function ($q) {
            $q->where('is_active', true)->orderBy('day_of_week')->orderBy('start_time');
        }])->get();
        $services = Service::all();

        $jadwalDokterArr = [];
        foreach ($doctors as $d) {
            $jadwalList = [];
            foreach ($d->schedules as $s) {
                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$s->day_of_week] ?? 'Unknown';
                $jamMulai = \Carbon\Carbon::parse($s->start_time)->format('H:i');
                $jamSelesai = \Carbon\Carbon::parse($s->end_time)->format('H:i');
                $jadwalList[] = $namaHari . ' (' . $jamMulai . ' - ' . $jamSelesai . ')';
            }
            $jadwalDokterArr[$d->id] = implode(', ', $jadwalList);
        }

        $currentMemberId = null;
        $currentDoctorId = null;

        if ($user->role === 'member') {
            $member = Member::where('user_id', $user->id)->first()
                ?? Member::where('email', $user->email)->first();

            $currentMemberId = $member?->id;
            $consultations = $member
                ? Consultation::with(['doctor', 'member', 'services'])->where('member_id', $member->id)->get()
                : collect();

            return view('consultations.index', compact('consultations', 'layout', 'members', 'doctors', 'services', 'currentMemberId', 'currentDoctorId', 'jadwalDokterArr', 'cartServiceIds'));
        }

        if ($user->role === 'dokter') {
            $doctor = Doctor::where('user_id', $user->id)->first()
                ?? Doctor::where('email', $user->email)->first();

            $currentDoctorId = $doctor?->id;

            $consultations = $currentDoctorId
                ? Consultation::with(['doctor', 'member', 'services'])
                ->where('doctor_id', $currentDoctorId)
                ->get()
                : collect();

            return view('consultations.index', compact(
                'consultations',
                'layout',
                'members',
                'doctors',
                'services',
                'currentMemberId',
                'currentDoctorId',
                'jadwalDokterArr',
                'cartServiceIds'
            ));
        }

        $consultations = Consultation::with(['doctor', 'member', 'services'])->get();
        return view('consultations.index', compact('consultations', 'layout', 'members', 'doctors', 'services', 'currentMemberId', 'currentDoctorId', 'jadwalDokterArr', 'cartServiceIds'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members  = Member::all();
        $doctors  = Doctor::with(['schedules' => function ($q) {
            $q->where('is_active', true)->orderBy('day_of_week')->orderBy('start_time');
        }])->get();
        $services = Service::all();
        $layout   = auth()->user()->role === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        $cartServiceIds = collect(session('cart', []))->pluck('id')->all();
        return view('consultations.create', compact('members', 'doctors', 'services', 'layout', 'cartServiceIds'));
        //                                                                                       
    }


    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'schedule'  => 'required|date|after:now',
            'services'  => 'required|array|min:1',
            'notes'     => 'nullable|string|max:500',
        ]);

        $scheduleDt = \Carbon\Carbon::parse($request->schedule);
        $isValidSlot = \App\Models\DoctorSchedule::where('doctor_id', $request->doctor_id)
            ->where('day_of_week', $scheduleDt->dayOfWeek)
            ->where('is_active', true)
            ->where('start_time', '<=', $scheduleDt->format('H:i:s'))
            ->where('end_time', '>', $scheduleDt->format('H:i:s'))
            ->exists();

        if (!$isValidSlot) {
            return redirect()->back()->withInput()->with('error', 'Jadwal yang dipilih tidak tersedia untuk dokter ini.');
        }

        $consultation = new Consultation();

        if (!Gate::allows('delete-permission') && auth()->user()->role !== 'admin') {
            $member = Member::where('user_id', auth()->user()->id)->first()
                ?? Member::where('email', auth()->user()->email)->first();

            if (!$member) {
                return redirect()->back()->with('error', 'Data member tidak ditemukan. Hubungi administrator.');
            }
            $consultation->member_id = $member->id;
        } else {
            $consultation->member_id = $request->input('member_id');
        }

        $consultation->doctor_id = $request->input('doctor_id');
        $consultation->schedule = $request->input('schedule');
        $consultation->notes = $request->input('notes');
        $consultation->save();

        $servicesSelected = $request->input('services', []);

        if (!empty($servicesSelected)) {
            $consultation->services()->attach($servicesSelected);
        }

        $request->session()->forget('cart');
        return redirect()->route('consultations.index')->with('success', 'Consultation created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $consultation = Consultation::with([
            'doctor',
            'member',
            'services',
            'messages.user'
        ])->findOrFail($id);

        $this->authorizeOwnership($consultation);

        $user   = auth()->user();
        $layout = $user->role === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        $pastConsultations = collect();

        if ($user->role === 'member') {
            $member = Member::where('user_id', $user->id)->first()
                ?? Member::where('email', $user->email)->first();
            if ($member) {
                $pastConsultations = Consultation::with(['doctor', 'services'])
                    ->where('member_id', $member->id)
                    ->where('id', '!=', $consultation->id)
                    ->orderByDesc('schedule')
                    ->get();
            }
        }

        if ($user->role === 'dokter') {
            $pastConsultations = Consultation::with(['member', 'services'])
                ->where('member_id', $consultation->member_id)
                ->where('doctor_id', $consultation->doctor_id)
                ->where('id', '!=', $consultation->id)
                ->orderByDesc('schedule')
                ->get();
        }

        if ($user->role === 'admin') {
            $pastConsultations = Consultation::with(['doctor', 'services'])
                ->where('member_id', $consultation->member_id)
                ->where('id', '!=', $consultation->id)
                ->orderByDesc('schedule')
                ->get();
        }

        return view('consultations.show', compact(
            'consultation',
            'pastConsultations',
            'layout'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $consultation = Consultation::findOrFail($id);

        $this->authorizeOwnership($consultation);

        $layout = auth()->user()->role === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        return view('consultations.edit', compact('consultation', 'layout'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $consultation = Consultation::findOrFail($id);

        $this->authorizeOwnership($consultation);

        $consultation->schedule = $request->input('schedule');
        $consultation->status = $request->input('status');
        $consultation->notes = $request->input('notes');
        $consultation->save();

        return redirect()
            ->route('consultations.index')
            ->with('success', 'Successfully updated data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $consultation = Consultation::findOrFail($id);

        $this->authorizeOwnership($consultation);

        try {
            $consultation->delete();
            return redirect()->route('consultations.index')
                ->with('success', 'Successfully deleted a consultation');
        } catch (\PDOException $ex) {
            $msg = "Make sure there is no related data before deleting it. please contact Administrator to know more about it.";
            return redirect()->route('consultations.index')->with('Status', $msg);
        }
    }

    /**
     * Get Edit Form via AJAX (Type A)
     */
    public function getEditForm(Request $request)
    {
        $data = Consultation::find($request->input('id'));
        $isAdmin = Gate::allows('delete-permission') || auth()->user()->role === 'admin';

        $member = Member::where('user_id', auth()->user()->id)->first()
            ?? Member::where('email', auth()->user()->email)->first();

        if (!$data || (!$isAdmin && (!$member || $member->id != $data->member_id))) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 403);
        }

        return response()->json([
            'status' => 'oke',
            'msg' => view('consultations.getEditForm', compact('data'))->render()
        ]);
    }

    /**
     * Save Data Update via AJAX (Type A)
     */
    public function saveDataUpdate(Request $request)
    {
        $data = Consultation::find($request->input('id'));
        $isAdmin = Gate::allows('delete-permission') || auth()->user()->role === 'admin';

        $member = Member::where('user_id', auth()->user()->id)->first()
            ?? Member::where('email', auth()->user()->email)->first();

        if (!$data || (!$isAdmin && (!$member || $member->id != $data->member_id))) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 403);
        }

        $data->schedule = $request->input('schedule');
        $data->status = $request->input('status');
        $data->notes = $request->input('notes');
        $data->save();

        return response()->json([
            'status' => 'oke'
        ]);
    }

    public function deleteData(Request $request)
    {
        $data = Consultation::find($request->input('id'));
        $isAdmin = Gate::allows('delete-permission') || auth()->user()->role === 'admin';

        $member = Member::where('user_id', auth()->user()->id)->first()
            ?? Member::where('email', auth()->user()->email)->first();

        if (!$data || (!$isAdmin && (!$member || $member->id != $data->member_id))) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 403);
        }

        $data->delete();

        return response()->json([
            'status' => 'oke'
        ]);
    }

    public function chat(string $id)
    {
        $consultation = Consultation::with(['doctor', 'member', 'messages.user'])->findOrFail($id);
        $this->authorizeOwnership($consultation);

        // Menggunakan strtolower untuk menghindari kesalahan pembacaan string huruf kapital
        $layout = strtolower(auth()->user()->role) === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        return view('consultations.chat', compact('consultation', 'layout'));
    }

    public function sendMessage(Request $request, string $id)
    {
        if (auth()->user()->role === 'admin') {
            return back()->with('error', 'Admin hanya dapat melihat percakapan, tidak bisa mengirim pesan.');
        }

        $request->validate(['message' => 'required|string|max:1000']);

        $consultation = Consultation::findOrFail($id);
        $this->authorizeOwnership($consultation);

        if ($consultation->status === 'done' || $consultation->status === 'cancelled') {
            return back()->with('error', 'Konsultasi ini sudah ditutup.');
        }

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'user_id'         => auth()->id(),
            'sender_role'     => auth()->user()->role,
            'message'         => $request->message,
        ]);

        if ($consultation->status === 'pending') {
            $consultation->update(['status' => 'confirmed']);
        }

        return back();
    }

    public function closeConsultation(string $id)
    {
        $consultation = Consultation::findOrFail($id);
        $this->authorizeOwnership($consultation);

        if (!in_array(auth()->user()->role, ['dokter', 'admin'])) {
            abort(403);
        }

        $consultation->update(['status' => 'done']);

        return redirect()->route('consultations.index')->with('success', 'Konsultasi berhasil ditutup.');
    }
}
