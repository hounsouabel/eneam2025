<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaitreMemoireController extends Controller
{
    public function index() {
        return view('frontend.menu1.eneam.depot-memoire.index');
    }
    public function licence() {
        
        return view('frontend.menu1.eneam.depot-memoire.formulaireLicence');
    }
}
