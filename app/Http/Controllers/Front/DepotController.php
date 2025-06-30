<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Entreprise;
use Illuminate\Http\Request;

class DepotController extends Controller
{
    //
    public function index() {
        return view('frontend.menu1.eneam.depot-memoire.index');
    }
    public function licence() {
        $entreprises = Entreprise::all();
        return view('frontend.menu1.eneam.depot-memoire.formulaireLicence', compact('entreprises'));
    }
    public function master() {
        return view('frontend.menu1.eneam.depot-memoire.formulaireMaster');
    }
    public function plainte() {
        return view('frontend.menu2.Depots.plainte.index');
    }
    public function maitre_memoire_licence() {
        
        return view('frontend.menu1.eneam.maitre-memoire.formulaireLicence');
    }
}