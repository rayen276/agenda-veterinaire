@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Détails du rendez-vous</h1>

<div class="bg-white p-6 rounded-lg shadow">
    <p><strong>Titre :</strong> {{ $rdv->titre }}</p>
    <p><strong>Client :</strong> {{ $rdv->client->nom ?? '-' }}</p>
    <p><strong>Animal :</strong> {{ $rdv->animal->nom ?? '-' }}</p>
    <p><strong>Collaborateur :</strong> {{ $rdv->collaborateur->nom ?? '-' }}</p>
    <p><strong>Date/Heure :</strong> {{ $rdv->date_heure }}</p>
    <p><strong>Type :</strong> {{ ucfirst($rdv->type) }}</p>
    <p><strong>Statut :</strong> {{ ucfirst($rdv->statut) }}</p>
</div>

{{-- Boutons de tri --}}
<div class="mt-6 flex gap-4">
    <a href="{{ route('rendezvous.show', ['rendezvous' => $rdv->id, 'tri' => 'asc']) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Trier par date ↑</a>
    <a href="{{ route('rendezvous.show', ['rendezvous' => $rdv->id, 'tri' => 'desc']) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Trier par date ↓</a>
</div>

{{-- Historique des rendez-vous du client --}}
@if($rdv->client)
<h2 class="text-xl font-bold mt-6 mb-2">Historique des rendez-vous du client</h2>
<ul class="bg-white rounded-lg shadow p-4">
    @php
        $tri = request()->get('tri', 'desc'); // récupère le paramètre tri depuis l'URL
        $rendezvousClient = $tri === 'asc' ? $rdv->client->rendezvous->sortBy('date_heure') : $rdv->client->rendezvous->sortByDesc('date_heure');
    @endphp
    @foreach($rendezvousClient as $histo)
        <li class="border-b py-2">
            {{ $histo->date_heure }} - {{ $histo->type }} ({{ $histo->statut }})
        </li>
    @endforeach
</ul>
@endif

{{-- Historique des rendez-vous de l’animal --}}
@if($rdv->animal)
<h2 class="text-xl font-bold mt-6 mb-2">Historique des rendez-vous de l’animal</h2>
<ul class="bg-white rounded-lg shadow p-4">
    @php
        $rendezvousAnimal = $tri === 'asc' ? $rdv->animal->rendezvous->sortBy('date_heure') : $rdv->animal->rendezvous->sortByDesc('date_heure');
    @endphp
    @foreach($rendezvousAnimal as $histo)
        <li class="border-b py-2">
            {{ $histo->date_heure }} - {{ $histo->type }} ({{ $histo->statut }})
        </li>
    @endforeach
</ul>
@endif

<a href="{{ route('rendezvous.index') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded-lg">Retour</a>
@endsection
