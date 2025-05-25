<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LMDController extends Controller
{
    public function index() {
        return view('frontend.menu1.formations.systemelmd.index');
    }
    public function bourse() {
        return view('frontend.menu1.eneam.bourse.index');
    }
}
