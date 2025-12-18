<?php

namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use App\Models\ContentModel;


use Illuminate\Http\Request;

class RoomController extends Controller
{
    
    
    public function index()
    {
        $roomData = ContentModel::where('id_category_content',3)->get();
        // dd($data);
        return view('website.room',compact('roomData'));
    }
    
} 
