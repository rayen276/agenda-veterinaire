<?php
// app/Http/Controllers/AnimalController.php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Client;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = Animal::with('client')->paginate(20);
        return view('animals.index', compact('animals'));
    }

    public function create()
    {
        $clients = Client::all();
        $especes = Animal::ESPECES;
        $sexes = Animal::SEXES;
        
        return view('animals.create', compact('clients', 'especes', 'sexes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'espece' => 'required|in:'.implode(',', Animal::ESPECES),
            'race' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
            'sexe' => 'required|in:'.implode(',', Animal::SEXES),
            'informations_medicales' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
        ]);

        Animal::create($validated);
        
        return redirect()->route('animals.index')
            ->with('success', 'Animal ajouté avec succès.');
    }

    public function show(Animal $animal)
    {
        $animal->load('client', 'visites.collaborateur', 'rendezvous');
        return view('animals.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $clients = Client::all();
        $especes = Animal::ESPECES;
        $sexes = Animal::SEXES;
        
        return view('animals.edit', compact('animal', 'clients', 'especes', 'sexes'));
    }

    public function update(Request $request, Animal $animal)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'espece' => 'required|in:'.implode(',', Animal::ESPECES),
            'race' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
            'sexe' => 'required|in:'.implode(',', Animal::SEXES),
            'informations_medicales' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
        ]);

        $animal->update($validated);
        
        return redirect()->route('animals.index')
            ->with('success', 'Animal modifié avec succès.');
    }

    public function destroy(Animal $animal)
    {
        $animal->delete();
        
        return redirect()->route('animals.index')
            ->with('success', 'Animal supprimé avec succès.');
    }
}