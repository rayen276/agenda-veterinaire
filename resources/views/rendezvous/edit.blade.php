@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Modifier un rendez-vous</h1>

<form action="{{ route('rendezvous.update', $rendezvous->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
    @csrf
    @method('PUT')

    <!-- Titre -->
    <div class="mb-4">
        <label class="block mb-1">Titre</label>
        <input type="text" name="titre" class="w-full border rounded p-2" value="{{ $rendezvous->titre }}" required>
    </div>

    <!-- Client et Animal -->
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block mb-1">Client</label>
            <select name="client_id" class="w-full border rounded p-2" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @if($client->id == $rendezvous->client_id) selected @endif>
                        {{ $client->nom }} {{ $client->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1">Animal</label>
            <select name="animal_id" class="w-full border rounded p-2">
                <option value="">-- Aucun --</option>
                @foreach($animals as $animal)
                    <option value="{{ $animal->id }}" @if($animal->id == $rendezvous->animal_id) selected @endif>
                        {{ $animal->nom }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Collaborateur -->
    <div class="mb-4">
        <label class="block mb-1">Collaborateur</label>
        <select name="collaborateur_id" class="w-full border rounded p-2" required>
            @foreach($collaborateurs as $collab)
                <option value="{{ $collab->id }}" @if($collab->id == $rendezvous->collaborateur_id) selected @endif>
                    {{ $collab->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Date/heure et Type -->
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block mb-1">Date et heure</label>
            <input type="datetime-local" name="date_heure" class="w-full border rounded p-2" 
                   value="{{ \Carbon\Carbon::parse($rendezvous->date_heure)->format('Y-m-d\TH:i') }}" required>
        </div>
        <div>
            <label class="block mb-1">Type</label>
            <select name="type" class="w-full border rounded p-2" required>
                @foreach($types as $type)
                    <option value="{{ $type }}" @if($rendezvous->type == $type) selected @endif>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Statut -->
    <div class="mb-4">
        <label class="block mb-1">Statut</label>
        <select name="statut" class="w-full border rounded p-2" required>
            @foreach($statuts as $statut)
                <option value="{{ $statut }}" @if($rendezvous->statut == $statut) selected @endif>
                    {{ ucfirst($statut) }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Notes -->
    <div class="mb-4">
        <label class="block mb-1">Notes</label>
        <textarea name="notes" class="w-full border rounded p-2" rows="4">{{ $rendezvous->notes }}</textarea>
    </div>

    <!-- Bouton de soumission -->
    <button type="submit" class="bg-green-600 text-black px-4 py-2 rounded-lg hover:bg-green-700">
        Mettre à jour
    </button>
</form>
@endsection
