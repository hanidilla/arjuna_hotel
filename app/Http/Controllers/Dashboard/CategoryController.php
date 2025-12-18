<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

use App\Models\ContentModel;
use Illuminate\Http\Request;
use App\Models\CategoryContentModel;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['categories'] = CategoryContentModel::all();
        return view('dashboard.Category_content.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.Category_content.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'add_category' => 'required|string|max:255'
        ]);
        CategoryContentModel::create([
            'name_category_content' => $request->input('add_category')
        ]);
        return redirect()->route('category')->with('success', 'Kategori berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        // $contents = ContentModel::all();

        // return view('dashboard.content.show', compact('contents'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CategoryContentModel::find($id)->delete();
        return redirect()->route('category')->with('success', 'Kategori berhasil dihapus.');
    }
}
