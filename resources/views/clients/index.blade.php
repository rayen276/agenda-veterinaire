@extends('layouts.app')

@section('content')
<div class="p-6">

    <!-- Header et Bouton Ajouter -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">👥 Clients</h1>
        <a href="{{ route('clients.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Ajouter Client
        </a>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Formulaire Recherche -->
    <div class="mb-4">
        <form method="GET" action="{{ route('clients.index') }}" class="flex space-x-2">
            <input type="text" name="search" placeholder="Recherche par client" 
                   value="{{ request('search') }}"
                   class="px-3 py-2 border rounded-lg w-full">
            <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-lg">🔍 Rechercher</button>
        </form>
    </div>

    <!-- Clients Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Prénom</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3">Position</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($clients as $client)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $client->nom }}</td>
                    <td class="px-4 py-3">{{ $client->prenom }}</td>
                    <td class="px-4 py-3">{{ $client->email }}</td>
                    <td class="px-4 py-3">{{ $client->telephone }}</td>
                    <td class="px-4 py-3">
                        @if($client->latitude && $client->longitude)
                            <a href="https://www.google.com/maps?q={{ $client->latitude }},{{ $client->longitude }}" 
                               target="_blank" class="text-blue-500 underline">
                                Voir sur Map
                            </a>
                        @else
                            <span class="text-gray-400">Non défini</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center space-y-2">
                        <!-- Animaux et Historique -->
                        @foreach($client->animals as $animal)
                            <div class="bg-gray-50 p-2 rounded shadow mb-1">
                                <strong>{{ $animal->nom_animal }}</strong> ({{ $animal->espece }})
                                <ul class="text-xs text-gray-600 ml-2">
                                    @foreach($animal->visites as $visite)
                                        <li>{{ $visite->date }} - {{ $visite->type_soin }} 
                                            @if($visite->notes) : {{ $visite->notes }} @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                        <!-- Boutons Actions -->
                        <div class="space-x-1 mt-2">
                            <a href="{{ route('clients.show', $client->id) }}" class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm shadow">Voir</a>
                            <a href="{{ route('clients.edit', $client->id) }}" class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm shadow">Modifier</a>
                            <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm shadow">Supprimer</button>
                            </form>
                            <a href="{{ route('clients.remind', $client->id) }}" 
                               class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm shadow">
                               Rappel
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        Aucun client trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Bouton Retour -->
    <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded-lg">Retour</a>

</div>
@endsection
