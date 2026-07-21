<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Member;
use App\Models\Article;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'member':
                return redirect()->route('catalog');

            case 'admin':
            case 'dokter':
                break;
            default:
                abort(403, 'Role tidak dikenali.');
        }

        $layout = 'layouts.adminlte4';

        $stats = [
            'jumlah_dokter'             => Doctor::count(),
            'jumlah_member'             => Member::count(),
            'jumlah_artikel'            => Article::count(),
            'jumlah_booking'            => Consultation::count(),
            'jumlah_konsultasi_aktif'   => Consultation::whereIn('status', ['pending', 'confirmed'])->count(),
            'jumlah_konsultasi_selesai' => Consultation::where('status', 'done')->count(),
        ];

        $consultationsRecent = Consultation::where(
            'created_at',
            '>=',
            Carbon::now()->subDays(6)
        )->get();

        $grouped = [];

        foreach ($consultationsRecent as $consultation) {

            $date = $consultation->created_at->format('Y-m-d');

            if (!isset($grouped[$date])) {
                $grouped[$date] = 0;
            }

            $grouped[$date]++;
        }

        ksort($grouped);

        $chart_labels = [];
        $chart_data   = [];

        foreach ($grouped as $date => $total) {

            $chart_labels[] = Carbon::parse($date)->format('d M');

            $chart_data[] = $total;
        }

        return view('dashboard', compact(
            'layout',
            'stats',
            'chart_labels',
            'chart_data'
        ));
    }
}