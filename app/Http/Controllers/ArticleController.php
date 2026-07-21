<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $user   = auth()->user();
        $layout = $user->role === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        $articles = Article::when($search, fn($q) => $q->where('title', 'like', '%' . $search . '%'))
            ->when($user->role === 'member', fn($q) => $q->where('status', 'published'))
            ->get();

        return view('articles.index', compact('articles', 'search', 'layout'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = new Article();
        $data->user_id = auth()->id() ?? 1;
        $data->title = $request->get('title');
        $data->slug = Str::slug($request->get('title'));
        $data->content = $request->get('content');
        $data->status = $request->get('status') ?? 'draft';
        $data->image = 'default-image.png';

        if ($data->status === 'published') {
            $data->published_at = now();
        }

        $data->save();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Successfully created data.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::findOrFail($id);
        $layout  = auth()->user()->role === 'member' ? 'layouts.eshop' : 'layouts.adminlte4';

        return view('articles.show', compact('article', 'layout'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {


        $article->title = $request->input('title');
        $article->slug = Str::slug($request->input('title'));
        $article->content = $request->input('content');
        $article->status = $request->input('status') ?? $article->status;

        if ($article->status === 'published' && null === $article->published_at) {
            $article->published_at = now();
        }

        $article->save();

        return redirect()->route('articles.index')
            ->with('success', 'Successfully updated data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $this->authorize('delete-permission', Auth::user());

        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Successfully deleted an article');
    }

    public function getImage($id)
    {
        $article = Article::findOrFail($id);

        return response()->json([
            'image' => $article->image
        ]);
    }

    public function getEditForm(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }

        $id = $request->id;
        $data = Article::find($id);
        return response()->json(array(
            'status' => 'oke',
            'msg' => view('articles.getEditForm', compact('data'))->render()
        ), 200);
    }

    public function getEditFormB(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }

        $id = $request->id;
        $data = Article::find($id);
        return response()->json(array(
            'status' => 'oke',
            'msg' => view('articles.getEditFormB', compact('data'))->render()
        ), 200);
    }

    public function saveDataUpdate(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'msg' => 'Unauthorized'], 401);
        }

        $id = $request->id;
        $data = Article::find($id);

        if (!$data) {
            return response()->json(['status' => 'error', 'msg' => 'Article not found'], 404);
        }

        $data->title = $request->input('title');
        $data->slug = Str::slug($request->input('title'));
        $data->content = $request->input('content'); 

        // Simpan status baru
        $data->status = $request->input('status') ?? $data->status;

        // Atur tanggal publish secara otomatis jika diubah ke published
        if ($data->status === 'published' && null === $data->published_at) {
            $data->published_at = now();
        }

        $data->save();

        return response()->json([
            'status' => 'oke',
            'msg' => 'Data article is up-to-date !'
        ]);
    }

    public function deleteData(Request $request)
    {
        $id = $request->id;
        $data = Article::findOrFail($id);

        $this->authorize('delete-permission', $data);
        $data->delete();

        return response()->json(array(
            'status' => 'oke',
            'msg' => 'Data article is removed !'
        ), 200);
    }
}
