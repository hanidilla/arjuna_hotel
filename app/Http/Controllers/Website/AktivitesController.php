<?php

namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;


use App\Models\ContentModel;
use Illuminate\Http\Request;

class AktivitesController extends Controller
{
    
    public function index()
    {
        $aktivData = ContentModel::where('id_category_content', 5)->get();
        return view('website.aktivites',compact('aktivData'));
    }


}
