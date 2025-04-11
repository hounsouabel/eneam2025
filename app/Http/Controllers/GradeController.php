<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $grades = Grade::with('enseignants')->get();

        return view('grades.index', compact('grades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        return view('grades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'created_by' => 'nullable|integer',
        ]);

        Grade::create($validated);

        notyf()->addSuccess('Grade créé avec succès.');
        return redirect()->route('grades.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Grade $grade): View
    {
        $grade->load('enseignants');

        return view('grades.show', compact('grade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Grade $grade): View
    {
        return view('grades.edit', compact('grade'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'updated_by' => 'nullable|integer',
        ]);

        $grade->update($validated);

        notyf()->addSuccess('Grade modifié avec succès.');
        return redirect()->route('grades.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Grade $grade): RedirectResponse
    {
        $grade->delete();

        notyf()->addSuccess('Grade supprimé avec succès.');
        return redirect()->route('grades.index');
    }
}