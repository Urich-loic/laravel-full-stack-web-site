<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
      public function allSlides(){
        
        return view('front.layout.slider', compact('sliders'));
    }
}
