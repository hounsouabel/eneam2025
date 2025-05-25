<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RechercheController extends Controller
{
    public function cream() {
        return view('frontend.menu1.recherches.cream.index');
    }
    public function publications() {
        return view('frontend.menu1.recherches.publications.index');
    }
    public function doctorants() {
        return view('frontend.menu1.recherches.doctorants.index');
    }
}
