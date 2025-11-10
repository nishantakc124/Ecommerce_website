<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Models\blogs;
use App\Models\Latest;
use App\Models\popular;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function cart(){
        return view('cart');
    }

    public function checkout(){
        return view('checkout');
    }

    public function welcome(){
        $blogs = blogs::all();
        $latest = Latest::all();
        $popular = popular::all();
        return view('welcome',compact('blogs','latest','popular'));
    }
}
