<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimerController extends Controller
{
    public function index(){
        $presets = [];
    if (Auth::check()) {
               $presets = Auth::user()->timerPresets; 
           }
           return view('timer.index', compact('presets'));
    }
}
