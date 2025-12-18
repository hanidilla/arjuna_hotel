<?php

namespace App\Http\Controllers;

use App\Models\ContentModel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // public function index()
    // {
    //     $data = ContentModel::where('id_category_content', 3)->get();
    //     return view('website.room', compact('data'));
    // }

    public function dashboard(){
        return view('dashboard');
    }

    // public function home()
    // {
    //     $roomData = ContentModel::where('id_category_content', 3)->get();
    //     return view('home.index', compact('roomData'));
    // }
}
