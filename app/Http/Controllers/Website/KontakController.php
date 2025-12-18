<?php

namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;

use App\Models\ContactModel;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    
    public function index()
    {   
        $kontak = ContactModel::all();
        return view('website.kontak', compact('kontak'));
        
    }


}
