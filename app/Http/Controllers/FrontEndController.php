<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Doctor;
use App\Models\Member;
use App\Models\Consultation;
use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    public function __construct()
    {
        
        $this->middleware('auth')->only('checkout');
    }

    /**
     * Halaman katalog — tampilkan semua services
     */
    public function home()
    {
        $services = Service::with('category')->get();
        return view('frontend.home', compact('services'));
    }
    public function doctorList()
    {
        $doctors = Doctor::with('category')->orderBy('name', 'asc')->get();
        
        return view('frontend.doctor', compact('doctors'));
    }

    /**
     * Detail satu service + form pilih layanan
     */
    public function detail(Service $service)
    {
        return view('frontend.detail', compact('service'));
    }

    /**
     * Tampilkan daftar layanan yang sudah dipilih (disimpan di session)
     */
    public function showSelection(Request $request)
    {
        $selected = $request->session()->get('cart', []);

        // load data service untuk tiap item yang dipilih
        foreach ($selected as $i => $item) {
            $selected[$i]['service'] = Service::find($item['id']);
        }

        $doctors = Doctor::all();

        return view('frontend.service-selection', ['cart' => $selected, 'doctors' => $doctors]);
    }

    /**
     * Tambah atau update service pada pilihan layanan (disimpan ke session, belum ke DB)
     */
    public function addService(Request $request, Service $service)
    {
        $selected = $request->session()->get('cart', []);

        $idx = -1;
        for ($i = 0; $i < count($selected); $i++) {
            if ($selected[$i]['id'] == $service->id) {
                $idx = $i;
            }
        }

        if ($idx < 0) {
            $selected[] = ['id' => $service->id, 'quantity' => $request->quantity ?? 1];
        } else {
            $selected[$idx]['quantity'] = $request->quantity ?? 1;
        }

        $request->session()->put('cart', $selected);

        return redirect()->route('service-selection')->with('status', 'Layanan berhasil ditambahkan ke pilihan Anda!');
    }

    /**
     * Hapus satu service dari pilihan layanan
     */
    public function removeService(Request $request, Service $service)
    {
        $selected = $request->session()->get('cart', []);

        $idx = -1;
        for ($i = 0; $i < count($selected); $i++) {
            if ($selected[$i]['id'] == $service->id) {
                $idx = $i;
            }
        }

        if ($idx >= 0) {
            array_splice($selected, $idx, 1);
        }

        $request->session()->put('cart', $selected);

        return redirect()->route('service-selection')->with('status', 'Layanan berhasil dibatalkan dari pilihan Anda.');
    }

    /**
     * Checkout — simpan consultation + attach services ke DB
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'schedule'  => 'required|date|after:now',
            'notes'     => 'nullable|string|max:500',
        ]);

        // Pastikan jadwal yang dikirim benar-benar salah satu slot aktif dokter ini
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

        $selected = $request->session()->get('cart', []);

        if (empty($selected)) {
            return redirect()->route('service-selection')->with('status', 'Anda belum memilih layanan apa pun!');
        }

        $member = Member::where('email', auth()->user()->email)->first();

        if (!$member) {
            return redirect()->back()->with('error', 'Data member tidak ditemukan. Hubungi administrator.');
        }

        $consultation = Consultation::create([
            'member_id' => $member->id,
            'doctor_id' => $request->doctor_id,
            'schedule'  => $request->schedule,
            'status'    => 'pending',  
            'notes'     => $request->notes,
        ]);


        foreach ($selected as $item) {
            $consultation->services()->attach($item['id']);
        }


        $request->session()->forget('cart');

        return redirect()->route('consultations.index')
            ->with('success', 'Booking berhasil! Konsultasi Anda telah dijadwalkan dengan status pending.');
    }
}
