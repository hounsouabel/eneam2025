<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    public function index() {
        return view('frontend.menu1.formations.departement.index');
    }
}
