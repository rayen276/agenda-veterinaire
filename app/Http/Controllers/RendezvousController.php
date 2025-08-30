<?php

namespace App\Http\Controllers;

use App\Models\Rendezvous;
use App\Models\Client;
use App\Models\Animal;
use App\Models\Collaborateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\RendezvousModifie;

class RendezvousController extends Controller
{
    public function index(Request $request)
    {
        $query = Rendezvous::with(['client', 'animal', 'collaborateur']);

        // Filtrage par date
        if ($request->filled('date')) {
            $query->whereDate('date_heure', $request->date);
        }

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrage par collaborateur
        if ($request->filled('collaborateur_id')) {
            $query->where('collaborateur_id', $request->collaborateur_id);
        }

        $rendezvous = $query->orderBy('date_heure')->paginate(20);
        $collaborateurs = Collaborateur::all();

        return view('rendezvous.index', compact('rendezvous', 'collaborateurs'));
    }

    public function create()
    {
        $clients = Client::all();
        $collaborateurs = Collaborateur::all();
        $types = ['consultation', 'urgence', 'vaccination', 'chirurgie'];
        $statuts = ['à venir', 'en cours', 'terminé', 'annulé'];

        return view('rendezvous.create', compact('clients', 'collaborateurs', 'types', 'statuts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_heure' => 'required|date',
            'type' => 'required|string',
            'statut' => 'required|string',
            'client_id' => 'required|exists:clients,id',
            'animal_id' => 'nullable|exists:animals,id',
            'collaborateur_id' => 'required|exists:collaborateurs,id',
            'notes' => 'nullable|string',
        ]);

        $validated['veterinaire_id'] = auth()->id();

        Rendezvous::create($validated);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous créé avec succès !');
    }

    public function show(Rendezvous $rendezvous)
    {
        $rdv = Rendezvous::with([
            'client.rendezvous' => fn($query) => $query->orderBy('date_heure', 'desc'),
            'animal.rendezvous' => fn($query) => $query->orderBy('date_heure', 'desc'),
            'collaborateur'
        ])->findOrFail($rendezvous->id);

        return view('rendezvous.show', compact('rdv'));
    }

    public function edit(Rendezvous $rendezvous)
    {
        $clients = Client::all();
        $collaborateurs = Collaborateur::all();
        $animals = $rendezvous->client ? $rendezvous->client->animals : Animal::all();

        $types = ['consultation', 'urgence', 'vaccination', 'chirurgie'];
        $statuts = ['à venir', 'en cours', 'terminé', 'annulé'];

        return view('rendezvous.edit', compact('rendezvous', 'clients', 'collaborateurs', 'animals', 'types', 'statuts'));
    }

    public function update(Request $request, Rendezvous $rendezvous)
    {
        $validated = $request->validate([
            'date_heure' => 'required|date',
            'type' => 'required|string',
            'statut' => 'required|string',
            'notes' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'animal_id' => 'nullable|exists:animals,id',
            'collaborateur_id' => 'required|exists:collaborateurs,id',
        ]);

        $validated['veterinaire_id'] = auth()->id();

        // Notifier en cas de modification importante
        if ($rendezvous->collaborateur_id != $request->collaborateur_id ||
            $rendezvous->date_heure != $request->date_heure) {
            Notification::send($rendezvous->collaborateur, new RendezvousModifie($rendezvous));
        }

        $rendezvous->update($validated);

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous modifié avec succès.');
    }

    public function destroy(Rendezvous $rendezvous)
    {
        $rendezvous->delete();

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous supprimé avec succès.');
    }

    public function calendar()
    {
        $collaborateurs = Collaborateur::all();
        return view('rendezvous.calendar', compact('collaborateurs'));
    }

    public function calendarData(Request $request)
    {
        $query = Rendezvous::with(['client', 'animal', 'collaborateur']);

        if ($request->filled('collaborateur_id')) {
            $query->where('collaborateur_id', $request->collaborateur_id);
        }

        $rendezvous = $query->get();

        $events = $rendezvous->map(function ($rdv) {
            return [
                'id' => $rdv->id,
                'title' => $rdv->client->nom . ' ' . $rdv->client->prenom .
                           ($rdv->animal ? ' - ' . $rdv->animal->nom : '') .
                           ' (' . $rdv->type . ')',
                'start' => $rdv->date_heure,
                'end' => date('Y-m-d H:i:s', strtotime($rdv->date_heure . ' +1 hour')),
                'color' => $this->getEventColor($rdv->type),
                'extendedProps' => [
                    'type' => $rdv->type,
                    'statut' => $rdv->statut,
                    'collaborateur' => $rdv->collaborateur->nom,
                ]
            ];
        });

        return response()->json($events);
    }

    private function getEventColor($type)
    {
        $colors = [
            'consultation' => '#3498db',
            'urgence' => '#e74c3c',
            'vaccination' => '#2ecc71',
            'chirurgie' => '#9b59b6'
        ];

        return $colors[$type] ?? '#95a5a6';
    }
    public function planningData(Request $request)
{
    $query = Rendezvous::query();

    if ($request->has('start') && $request->has('end')) {
        $query->whereBetween('date_heure', [$request->start, $request->end]);
    }

    $events = $query->with(['client', 'collaborateur'])->get();

    $formatted = $events->map(function ($rdv) {
        return [
            'id'    => $rdv->id,
            'title' => $rdv->client->nom . ' - ' . $rdv->type,
            'start' => $rdv->date_heure,
            'end'   => \Carbon\Carbon::parse($rdv->date_heure)->addHour(),
            'color' => $rdv->statut == 'terminé' ? 'green' : ($rdv->statut == 'annulé' ? 'red' : 'blue'),
        ];
    });

    return response()->json($formatted);
}

}
