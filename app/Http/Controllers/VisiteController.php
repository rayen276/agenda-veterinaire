<?php
// app/Http/Controllers/VisiteController.php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Models\Animal;
use App\Models\Collaborateur;
use Illuminate\Http\Request;

class VisiteController extends Controller
{
    public function index()
    {
        $visites = Visite::with(['animal.client', 'collaborateur'])->paginate(20);
        return view('visites.index', compact('visites'));
    }

    public function create()
    {
        $animals = Animal::all();
        $collaborateurs = Collaborateur::all();
        $types_soin = Visite::TYPES_SOIN;
        
        return view('visites.create', compact('animals', 'collaborateurs', 'types_soin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type_soin' => 'required|in:'.implode(',', Visite::TYPES_SOIN),
            'notes' => 'nullable|string',
            'prix' => 'nullable|numeric',
            'animal_id' => 'required|exists:animals,id',
            'collaborateur_id' => 'required|exists:collaborateurs,id',
        ]);

        Visite::create($validated);
        
        return redirect()->route('visites.index')
            ->with('success', 'Visite enregistrée avec succès.');
    }

    public function show(Visite $visite)
    {
        $visite->load('animal.client', 'collaborateur');
        return view('visites.show', compact('visite'));
    }

    public function edit(Visite $visite)
    {
        $animals = Animal::all();
        $collaborateurs = Collaborateur::all();
        $types_soin = Visite::TYPES_SOIN;
        
        return view('visites.edit', compact('visite', 'animals', 'collaborateurs', 'types_soin'));
    }

    public function update(Request $request, Visite $visite)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type_soin' => 'required|in:'.implode(',', Visite::TYPES_SOIN),
            'notes' => 'nullable|string',
            'prix' => 'nullable|numeric',
            'animal_id' => 'required|exists:animals,id',
            'collaborateur_id' => 'required|exists:collaborateurs,id',
        ]);

        $visite->update($validated);
        
        return redirect()->route('visites.index')
            ->with('success', 'Visite modifiée avec succès.');
    }

    public function destroy(Visite $visite)
    {
        $visite->delete();
        
        return redirect()->route('visites.index')
            ->with('success', 'Visite supprimée avec succès.');
    }
}