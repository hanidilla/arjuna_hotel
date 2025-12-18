<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\CategoryContentModel;
use App\Models\ContentModel;
use Illuminate\Http\Request;
use App\Models\ContactModel;

class HomeController extends Controller
{

    public function index()
    {
        $homeData = ContentModel::where('id_category_content', 2)->get();
        $roomData = ContentModel::where('id_category_content', 3)->get();
        $restoData = ContentModel::where('id_category_content', 4)->get();
        $kontak = ContactModel::all();
        $aktivData = ContentModel::where('id_category_content', 5)->get();
        return view('website.home', compact('roomData', 'restoData', 'kontak', 'aktivData', 'homeData'));
    }
}
