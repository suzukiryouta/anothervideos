<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index() {
        // another/videos.blade.php を表示する
        return view('another.videos');
    }
}
