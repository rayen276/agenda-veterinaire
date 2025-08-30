@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📋 Rendez-vous</h1>
        <a href="{{ route('rendezvous.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Nouveau RDV
        </a>
    </div>

    <!-- Filtres -->
    <div class="bg-white p-4 rounded-xl shadow mb-6">
        <form method="GET" action="{{ route('rendezvous.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="date" value="{{ request('date') }}" class="mt-1 block w-full border rounded-md p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Statut</label>
                <select name="statut" class="mt-1 block w-full border rounded-md p-2">
                    <option value="">Tous</option>
                    @foreach(App\Models\Rendezvous::STATUTS as $statut)
                        <option value="{{ $statut }}" {{ request('statut') == $statut ? 'selected' : '' }}>{{ $statut }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Collaborateur</label>
                <select name="collaborateur_id" class="mt-1 block w-full border rounded-md p-2">
                    <option value="">Tous</option>
                    @foreach($collaborateurs as $collab)
                        <option value="{{ $collab->id }}" {{ request('collaborateur_id') == $collab->id ? 'selected' : '' }}>{{ $collab->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-gray-700 text-black px-4 py-2 rounded-lg w-full">Filtrer</button>
            </div>
        </form>
    </div>

    <!-- Tableau des rendez-vous -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                <tr>
                    <th class="px-4 py-3">Date/Heure</th>
                    <th class="px-4 py-3">Client</th>
                    <th class="px-4 py-3">Animal</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Collaborateur</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($rendezvous as $rdv)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">
    {{ \Carbon\Carbon::parse($rdv->date_heure)->format('d/m/Y H:i') }}
</td>

                    <td class="px-4 py-3 font-medium">{{ $rdv->client->nom }} {{ $rdv->client->prenom }}</td>
                    <td class="px-4 py-3">{{ $rdv->animal->nom ?? 'Non spécifié' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs 
                            @if($rdv->type == 'urgence') bg-red-100 text-red-800
                            @elseif($rdv->type == 'consultation') bg-blue-100 text-blue-800
                            @elseif($rdv->type == 'vaccination') bg-green-100 text-green-800
                            @else bg-purple-100 text-purple-800 @endif">
                            {{ $rdv->type }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs 
                            @if($rdv->statut == 'à venir') bg-yellow-100 text-yellow-800
                            @elseif($rdv->statut == 'en cours') bg-blue-100 text-blue-800
                            @elseif($rdv->statut == 'terminé') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $rdv->statut }}
                        </span>
                    </td>
                   <td class="px-4 py-3">
    {{ $rdv->collaborateur?->nom ?? '—' }}
</td>

                    <td class="px-4 py-3 text-center space-x-2">
                        <a href="{{ route('rendezvous.show', $rdv->id) }}" class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm shadow">Voir</a>
                        <a href="{{ route('rendezvous.edit', $rdv->id) }}" class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm shadow">Modifier</a>
                        <form action="{{ route('rendezvous.destroy', $rdv->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm shadow" onclick="return confirm('Supprimer ce rendez-vous?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        Aucun rendez-vous trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $rendezvous->links() }}
    </div>
    <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded-lg">Retour</a>
</div>
@endsection