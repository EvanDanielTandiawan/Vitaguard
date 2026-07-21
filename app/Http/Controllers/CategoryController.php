<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layout = 'layouts.adminlte4';
        $categories = Category::all();
        return view('categories.index', compact('categories', 'layout'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $layout = 'layouts.adminlte4';
        return view('categories.create', compact('layout'));
    }

    public function store(Request $request)
    {
        $this->authorize('delete-permission', Category::class);

       
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $categoryName = trim($request->get('category_name'));

        
        $isDuplicate = Category::where('category_name', $categoryName)->exists();

        if ($isDuplicate) {
            return back()->withInput()->with('error_duplicate', 'Nama kategori sudah terdaftar di sistem.');
        }

        
        $data = new Category();
        $data->category_name = $categoryName;
        $data->image = 'default-image.png';
        $data->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Successfully created data.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $layout = 'layouts.adminlte4';
        return view('categories.edit', compact('category', 'layout'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $categoryName = trim($request->category_name);

        $isDuplicate = Category::where('category_name', $categoryName)
            ->where('id', '!=', $category->id)
            ->exists();

        if ($isDuplicate) {
            return back()->withInput()->with('error_duplicate', 'Nama kategori sudah digunakan oleh kategori lain.');
        }

        $category->category_name = $categoryName;
        $category->save();
        return redirect()->route('categories.index')->with('success', 'Successfully updated data');
    }

    public function getEditForm(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }
        $id = $request->id;
        $data = Category::find($id);
        return response()->json([
            'status' => 'oke',
            'msg' => view('categories.getEditForm', compact('data'))->render()
        ], 200);
    }

    public function getEditFormB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }
        $id = $request->id;
        $data = Category::find($id);
        return response()->json([
            'status' => 'oke',
            'msg' => view('categories.getEditFormB', compact('data'))->render()
        ], 200);
    }

    public function saveDataUpdate(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }

        $request->validate([
            'id'   => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
        ]);

        $id = (int) $request->id;
        $categoryName = trim($request->name);

        $isDuplicate = Category::where('category_name', $categoryName)
            ->where('id', '!=', $id)
            ->exists();

        if ($isDuplicate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nama kategori sudah digunakan oleh kategori lain.'
            ], 422);
        }

        $data = Category::find($id);
        $data->category_name = $categoryName;
        $data->save();

        return response()->json(['status' => 'oke', 'msg' => 'type data is up-to-date !']);
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete-permission', Auth::user());
        try {
            $category->delete();
            return redirect()->route('categories.index')->with('success', 'Category deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->with('error', 'Delete failed');
        }
    }

    public function deleteData(Request $request)
    {
        $id = $request->id;
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['status' => 'oke', 'msg' => 'Category deleted successfully']);
    }
}
