<?php

namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;


use App\Models\ContentModel;
use Illuminate\Http\Request;

class RestoranController extends Controller
{
    
    public function index()
    {
        $restoData = ContentModel::where('id_category_content', 4)->get();
        return view('website.restoran',compact('restoData'));
    }


}
