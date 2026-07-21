<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index()
    {
        $layout = 'layouts.adminlte4';
        $services = Service::with('category')->get();
        $categories = Category::all();
        return view('services.index', compact('services', 'categories', 'layout'));
    }

    public function create()
    {
        $layout = 'layouts.adminlte4';
        $categories = Category::all();
        return view('services.create', compact('categories', 'layout'));
    }

    public function store(Request $request)
    {
       
        $request->validate([
            'service_name' => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id', 
            'price'        => 'required|numeric|min:0',        
            'availability' => 'required|string',
            'description'  => 'nullable|string',
        ]);


        $isDuplicate = Service::where('service_name', trim($request->service_name))->exists();

        if ($isDuplicate) {
            return back()->withInput()->with('error_duplicate', 'Nama layanan sudah terdaftar di sistem. Silakan gunakan nama lain.');
        }

        Service::create([
            'service_name' => trim($request->service_name),
            'description'  => $request->description,
            'availability' => $request->availability,
            'price'        => $request->price,
            'category_id'  => $request->category_id,
        ]);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Service $service)
    {
        $layout = 'layouts.adminlte4';
        $categories = Category::all();
        return view('services.edit', compact('service', 'categories', 'layout'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'service_name' => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'price'        => 'required|numeric|min:0',
            'availability' => 'required|string',
            'description'  => 'nullable|string',
        ]);

        $isDuplicate = Service::where('service_name', trim($request->service_name))
            ->where('id', '!=', $id)
            ->exists();

        if ($isDuplicate) {
            return back()->withInput()->with('error_duplicate', 'Nama layanan sudah digunakan oleh layanan lain.');
        }

        $service->update([
            'service_name' => trim($request->service_name),
            'description'  => $request->description,
            'availability' => $request->availability,
            'price'        => $request->price,
            'category_id'  => $request->category_id,
        ]);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete-permission', Auth::user());

        $service->delete();
        return redirect()->route('services.index')->with('success', 'Successfully deleted a service');
    }

    public function showDetail(Service $service)
    {
        $html = "<strong>Name:</strong> " . $service->service_name . "<br>" .
            "<strong>Description:</strong> " . $service->description . "<br>" .
            "<strong>Price:</strong> Rp " . number_format($service->price, 0, ',', '.');

        return response()->json(['html' => $html]);
    }

    public function getEditForm(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }

        $id = $request->id;
        $data = Service::find($id);
        $categories = Category::all();

        return response()->json([
            'status' => 'oke',
            'msg' => view('services.getEditForm', compact('data', 'categories'))->render()
        ]);
    }

    public function getEditFormB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }

        $data = Service::find($request->id);
        $categories = Category::all();

        return response()->json([
            'status' => 'oke',
            'msg' => view('services.getEditFormB', compact('data', 'categories'))->render()
        ]);
    }

    public function saveDataUpdate(Request $request)
    {
       
        $request->validate([
            'id'           => 'required|exists:services,id',
            'service_name' => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'price'        => 'required|numeric|min:0',
            'availability' => 'required|string',
            'description'  => 'nullable|string',
        ]);

        $id = (int) $request->input('id');
        $serviceName = trim($request->input('service_name'));

        
        $isDuplicate = Service::where('service_name', $serviceName)
            ->where('id', '!=', $id)
            ->exists();

        if ($isDuplicate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nama layanan sudah digunakan oleh layanan lain.'
            ], 422); 
        }

        
        $service = Service::findOrFail($id);
        $service->update([
            'service_name' => $serviceName,
            'description'  => $request->input('description'),
            'availability' => $request->input('availability'),
            'price'        => $request->input('price'),
            'category_id'  => $request->input('category_id'),
        ]);

        return response()->json(['status' => 'oke']);
    }

    public function deleteData(Request $request)
    {
        $data = Service::findOrFail($request->id);
        $data->delete();

        return response()->json(['status' => 'oke']);
    }
}
