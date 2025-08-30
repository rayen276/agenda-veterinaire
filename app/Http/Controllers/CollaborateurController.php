<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collaborateur;
use App\Models\Rendezvous;
use App\Models\Notification;
use Carbon\Carbon;

class CollaborateurController extends Controller
{
    public function index()
    {
        $collaborateurs = Collaborateur::all();
        return view('collaborateurs.index', compact('collaborateurs'));
    }

    public function create()
    {
        return view('collaborateurs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'disponibilites' => 'nullable|string',
            'absences' => 'nullable|string',
        ]);

        Collaborateur::create($data);

        return redirect()->route('collaborateurs.index')->with('success', 'Collaborateur ajouté !');
    }

    public function show(Request $request, $id)
    {
        $collaborateur = Collaborateur::with(['rendezvous'])->findOrFail($id);

        // Date de départ configurable via query param ?start=YYYY-MM-DD
        $startDate = $request->query('start') ? Carbon::parse($request->query('start')) : Carbon::today();

        // Générer 7 jours à partir de la date de départ
        $jours = [];
        for ($i = 0; $i < 7; $i++) {
            $jours[] = $startDate->copy()->addDays($i)->toDateString();
        }

        // Heures du planning (8h à 17h)
        $heures = [];
        for ($h = 8; $h <= 17; $h++) {
            $heures[] = sprintf('%02d:00', $h);
        }

        // ⚡ Récupérer les rendez-vous groupés par date
        $rendezvous = Rendezvous::where('collaborateur_id', $collaborateur->id)
            ->get()
            ->groupBy(function ($rdv) {
                return Carbon::parse($rdv->date)->toDateString();
            });

        return view('collaborateurs.show', compact('collaborateur', 'rendezvous', 'jours', 'heures', 'startDate'));
    }

    public function edit($id)
    {
        $collaborateur = Collaborateur::findOrFail($id);
        return view('collaborateurs.edit', compact('collaborateur'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'disponibilites' => 'nullable|string',
            'absences' => 'nullable|string',
        ]);

        $collaborateur = Collaborateur::findOrFail($id);
        $collaborateur->update($data);

        return redirect()->route('collaborateurs.index')->with('success', 'Collaborateur mis à jour !');
    }

    public function destroy($id)
    {
        $collaborateur = Collaborateur::findOrFail($id);
        $collaborateur->delete();

        return redirect()->route('collaborateurs.index')->with('success', 'Collaborateur supprimé !');
    }
}
