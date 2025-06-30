<?php

namespace App\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use App\Models\GestionMemoires\Memoire;
use App\Models\GestionMemoires\Binome;

use Illuminate\Http\Request;

class MemoireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $routeName = $request->route()->getName();

        $memoires = collect();

        $title = "Mémoires";

        if($routeName === "memoires.index") {

            $titlepage = "Gestion des mémoires";

            $memoires = Memoire::with('binome','fichier')->get();

            return view('app.memoires.memoires', compact( 'memoires', 'titlepage', 'title'));


        } elseif ($routeName === "memoires.soutenus") {

            $titlepage = "Gestion des mémoires";

            $memoires = Memoire::with('binome','fichier')
                        ->where('statut', 'Soutenu')
                        ->get();
            return view('app.memoires.index', compact( 'memoires', 'titlepage', 'title'));
        }

    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $binomes = Binome::get();
        $titlepage = "Ajouter un mémoires";
        $title = "Mémoires";

        return view('app.memoires.create', compact( 'binomes', 'titlepage', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
