<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CousUacController extends Controller
{
    public function index() {
        return view('frontend.menu1.vieUniversitaire.cousUac.index');
    }
}
