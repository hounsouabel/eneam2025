<?php

namespace App\Http\Controllers;

use App\Models\Cycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppController extends Controller
{
    /**
     * Display the main dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->hasRole('ROLE_ADMINISTRATEUR')) {
            $ufr = $user->ufr;
            $cycles = Cycle::get();
            return view('app.index', compact('ufr', 'cycles'));
        }
        else if ($user->hasRole('ROLE_MANAGER')) {
            $ufr = $user->ufr;
            $cycles = Cycle::get();
            return view('app.index', compact('ufr', 'cycles'));
        }
        else if(Auth::user()->hasRole('ROLE_CD')) {
            $departement = $user->departement;
            $cycles = Cycle::get();
            $ufr = $user->ufr;
            return view('admin.dashboards.dashboard-cd', compact('departement', 'cycles','ufr'));
        }
        else if ($user->hasRole('ROLE_MANAGER')) {
            return view('app.index');
        }
        else if(Auth::user()->hasRole('ROLE_PERSONNEL') || Auth::user()->hasRole('ROLE_ASSISTANT_PERSONNEL')) {
            $cycles = Cycle::get();
            $ufr = $user->ufr;
            return view('admin.dashboards.dashboard-personnel', compact('cycles', 'ufr'));
        }
        else if ($user->hasRole('ROLE_PROGRAMMATION') || $user->hasRole('ROLE_ASSISTANT_PROGRAMMATION')) {
            $ufr = $user->ufr;
            return view('admin.dashboards.dashboard-programmation', compact('ufr'));

        } 
    }
}
