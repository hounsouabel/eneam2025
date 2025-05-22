<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FonctionnementController extends Controller
{
    public function index() {
        return view('frontend.menu1.eneam.fonctionnement.index');
    }
}
