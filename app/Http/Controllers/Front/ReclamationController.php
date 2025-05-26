<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class reclamationController extends Controller
{
    //
    public function index() {
        return view('frontend.menu1.eneam.reclamation.index');
    }
    public function reclamation() {
        return view('frontend.menu1.eneam.reclamation.formulaireReclamation');
    }
    public function suivie() {
        return view('frontend.menu1.eneam.reclamation.suiviReclamation');
    }
    
}