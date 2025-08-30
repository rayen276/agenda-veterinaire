<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Twilio\Rest\Client as TwilioClient;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $clients = Client::with(['animals.visites'])
            ->when($search, function ($query, $search) {
                $query->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhereHas('animals', function ($q) use ($search) {
                          $q->where('nom', 'like', "%{$search}%") // corrigé nom_animal → nom
                            ->orWhereHas('visites', function ($v) use ($search) {
                                $v->where('type_soin', 'like', "%{$search}%");
                            });
                      });
            })
            ->orderBy('nom') // tri par nom par défaut, tu peux changer ou ajouter tri croissant/decroissant via request
            ->get();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'nullable|email|unique:clients,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')->with('success', 'Client ajouté avec succès !'); 
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')->with('success','Client modifié.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success','Client supprimé.');
    }
    public function updateNotes(Request $request, Visite $visite)
{
    $request->validate([
        'notes' => 'nullable|string|max:500',
    ]);

    $visite->notes = $request->notes;
    $visite->save();

    return redirect()->back()->with('success', 'Note mise à jour.');


}


public function sendReminder(Client $client)
{
    // Vérifier que le client a un téléphone
    if (!$client->telephone) {
        return redirect()->back()->with('error', 'Le client n\'a pas de numéro de téléphone.');
    }

    // --- Option Twilio ---
    $sid    = env('TWILIO_SID');
    $token  = env('TWILIO_AUTH_TOKEN');
    $from   = env('TWILIO_NUMBER'); // numéro Twilio
    $twilio = new TwilioClient($sid, $token);

    try {
        $twilio->messages->create($client->telephone, [
            'from' => $from,
            'body' => "Bonjour {$client->nom}, ceci est un rappel pour votre rendez-vous chez le vétérinaire."
        ]);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Impossible d\'envoyer le rappel : ' . $e->getMessage());
    }

    // Retour avec message de succès
    return redirect()->back()->with('success', "Rappel envoyé au client {$client->nom} sur le numéro {$client->telephone}.");
}


}
