<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DossierMedical;
use App\Models\Client;
use App\Models\Animal;

class DossierMedicalController extends Controller
{
    public function index()
    {
        $dossiers = DossierMedical::with(['client', 'animal'])->get();
        return view('dossier_medical.index', compact('dossiers'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('dossier_medical.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'animal_id' => 'required|exists:animals,id',
            'traitement' => 'required|string',
            'date_consultation' => 'required|date',
            'description' => 'nullable|string',
        ]);

        DossierMedical::create($request->all());

        return redirect()->route('dossier_medical.index')->with('success', 'Dossier médical créé avec succès.');
    }

    public function show(DossierMedical $dossier)
    {
        $dossier->load(['client', 'animal']);
        return view('dossier_medical.show', compact('dossier'));
    }

    public function edit(DossierMedical $dossier)
    {
        $clients = Client::all();
        $dossier->load('animal');
        return view('dossier_medical.edit', compact('dossier', 'clients'));
    }

    public function update(Request $request, DossierMedical $dossier)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'animal_id' => 'required|exists:animals,id',
        'traitement' => 'required|string',
        'date_consultation' => 'required|date',
        'description' => 'nullable|string',
    ]);

    $dossier->update($request->all());

    
    return redirect()->route('dossier_medical.index')->with('success', 'Dossier médical mis à jour avec succès.');
}


    public function destroy(DossierMedical $dossier)
    {
        $dossier->delete();
        return redirect()->route('dossier_medical.index')->with('success', 'Dossier médical supprimé.');
    }
}
