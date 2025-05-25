<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommuniqueController extends Controller
{
    public function index() {
        return view('frontend.menu1.eneam.communique.index');
    }
    public function lire($id) {
        return view('frontend.menu1.eneam.communique.lireCommunique');
    }
}
