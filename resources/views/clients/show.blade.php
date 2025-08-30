@extends('layouts.app')

@section('content')
<div class="p-6 bg-white rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-4">{{ $client->nom }} {{ $client->prenom }}</h1>

    <!-- Coordonnées -->
    <div class="mb-6">
        <p><strong>Email:</strong> {{ $client->email }}</p>
        <p><strong>Téléphone:</strong> {{ $client->telephone }}</p>
        @if($client->latitude && $client->longitude)
            <p>
                <strong>Position:</strong> 
                <a href="https://www.google.com/maps?q={{ $client->latitude }},{{ $client->longitude }}" target="_blank" class="text-blue-500 underline">
                    Voir sur Map
                </a>
            </p>
        @endif
    </div>

    <!-- Animaux et visites -->
    <div>
        <h2 class="text-xl font-semibold mb-4">🐾 Animaux et Historique des visites</h2>
        
        @forelse($client->animals as $animal)
            <div class="mb-6 border-l-4 border-gray-300 pl-4">
                <h3 class="font-medium text-lg mb-2">{{ $animal->nom }}</h3>

                @forelse($animal->visites as $visite)
                    <div class="ml-2 mt-2 p-2 bg-gray-50 rounded">
                        <span class="font-semibold">{{ $visite->type_soin }}</span> - <span class="text-gray-600">{{ $visite->date }}</span>
                        @if($visite->notes)
                            <em class="text-gray-500">({{ $visite->notes }})</em>
                        @endif

                        <!-- Formulaire pour ajouter/modifier des notes privées -->
                        <form action="{{ route('visites.updateNotes', $visite->id) }}" method="POST" class="mt-2 flex gap-2 items-center">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="notes" value="{{ $visite->notes }}" placeholder="Ajouter une note privée" class="border p-1 rounded flex-1">
                            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition-colors">💾</button>
                        </form>
                    </div>
                @empty
                    <p class="ml-2 text-gray-500">Pas de visites enregistrées pour cet animal.</p>
                @endforelse
            </div>
        @empty
            <p class="text-gray-500">Ce client n'a pas d'animaux enregistrés.</p>
        @endforelse
    </div>

</div>
@endsection
