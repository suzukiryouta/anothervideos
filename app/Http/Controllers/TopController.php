<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TopController extends Controller
{
    //アバウトページ
    public function about(){
        return view('about');
    }
}
