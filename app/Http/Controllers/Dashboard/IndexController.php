<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\CategoryContentModel;
use App\Models\ContentModel;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;

class IndexController extends Controller
{

    public function index($id_category_content = null)
    {
        // Ambil semua kategori untuk sidebar atau navbar
        //dd($id_category_content);
        $categories = CategoryContentModel::all();
        $selectedCategory = null;
        if ($id_category_content) {
            $selectedCategory = CategoryContentModel::find($id_category_content);
        }
        // Ambil konten yang sesuai dengan kategori yang dipilih
        $contents = [];
        if ($id_category_content) {
            $contents = CategoryContentModel::find($id_category_content)->get();
        }
        //dd($categories, $selectedCategory, $contents);
        // Kirim data ke view, termasuk categories untuk navbar
        return view('dashboard.index', compact('categories', 'contents', 'id_category_content', 'selectedCategory'));
    }
}
