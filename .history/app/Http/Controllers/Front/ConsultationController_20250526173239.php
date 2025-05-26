<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    //
    public function index() {
        return view('frontend.menu2.consultations.resultat.index');
    }

    public function deliberation()
    {
        return view('frontend.menu2.consultations.deliberation.index');
    }
}
