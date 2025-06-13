<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActualiteController extends Controller
{
   public function index() {
    return view('frontend.menu1.eneam.actualite.index');
   }
   public function read($id) {
    return view('frontend.menu1.eneam.actualite.lire-article');
   }

}
