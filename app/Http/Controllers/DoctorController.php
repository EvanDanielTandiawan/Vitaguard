<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layout = 'layouts.adminlte4';

        $doctors = Doctor::with(['category', 'user'])
            ->orderBy('name')
            ->get();

        return view('doctors.index', compact('layout', 'doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $layout = 'layouts.adminlte4';
        $categories = Category::orderBy('category_name')->get();

        return view('doctors.create', compact('layout', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'unique:users,email',
                'unique:doctors,email',
            ],

            'password' => 'required|string|min:8|confirmed',

            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'bio' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'dokter',
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'specialization' => $validated['specialization'],
                'phone' => $validated['phone'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'category_id' => $validated['category_id'],
            ]);
        });

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        $layout = 'layouts.adminlte4';

        $doctor->load(['category', 'user']);

        return view('doctors.show', compact('layout', 'doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Menampilkan halaman form edit dokter
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);

        $categories = Category::orderBy('category_name')->get();

        $layout = 'layouts.adminlte4';

        return view('doctors.edit', compact('doctor', 'categories', 'layout'));
    }
    /**
     * Update the specified resource in storage.
     */
    // Menyimpan perubahan data dokter
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone'          => 'nullable|string|max:30',
            'bio'            => 'nullable|string',
            'category_id'    => 'required|exists:categories,id',
        ]);

        DB::transaction(function () use ($doctor, $validated) {

    
            if ($doctor->user) {
                $doctor->user->update([
                    'name' => $validated['name'],
                ]);
            }

            $doctor->update([
                'name'           => $validated['name'],
                'specialization' => $validated['specialization'],
                'phone'          => $validated['phone'] ?? null,
                'bio'            => $validated['bio'] ?? null,
                'category_id'    => $validated['category_id'],
            ]);
        });

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }
    /**
     * AJAX: return edit form.
     */
    public function getEditForm(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => 'error',
                'msg' => 'Unauthorized'
            ], 401);
        }

        $data = Doctor::findOrFail($request->id);

        $categories = Category::orderBy('category_name')->get();

        return response()->json([
            'status' => 'oke',
            'msg' => view('doctors.getEditForm', compact('data', 'categories'))->render(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $this->authorize('delete-permission', Auth::user());

        DB::transaction(function () use ($doctor) {

            $user = $doctor->user;

            $doctor->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Dokter berhasil dihapus.');
    }

    /**
     * AJAX Delete
     */
    public function deleteData(Request $request)
    {
        $doctor = Doctor::findOrFail($request->id);

        DB::transaction(function () use ($doctor) {

            $user = $doctor->user;

            $doctor->delete();

            if ($user) {
                $user->delete();
            }
        });

        return response()->json([
            'status' => 'oke',
            'msg' => 'Doctor deleted successfully'
        ]);
    }
}
