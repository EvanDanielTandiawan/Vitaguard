<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    |
    */

    use AuthenticatesUsers;

    /**
     * Jalur pengalihan utama setelah user berhasil login.
     * Diarahkan langsung ke rute utama proyek Anda (categories) sesuai konfigurasi rute baru kita.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Menampilkan Form Login Kustom VitaGuard (AdminLTE 4)
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showLoginForm()
    {
       
        return view('auth.login');
    }
}
