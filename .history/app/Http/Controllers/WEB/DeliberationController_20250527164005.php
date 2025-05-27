<?php


namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeliberationController extends Controller
{   public function index() 
    {
        return view('frontend.menu2.consultations.deliberation.index');
    }
}