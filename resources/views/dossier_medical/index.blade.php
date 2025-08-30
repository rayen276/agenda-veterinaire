
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold"> Liste des Dossiers Médicaux</h1>
        <a href="{{ route('dossier_medical.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            + Ajouter un dossier médical
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border border-gray-200 rounded-lg shadow">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">#</th>
                <th class="p-2 border">Client</th>
                <th class="p-2 border">Animal</th>
                <th class="p-2 border">Espèce</th>
                <th class="p-2 border">Traitement</th>
                <th class="p-2 border">Date Consultation</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dossiers as $dossier)
                <tr class="hover:bg-gray-50">
                    <td class="p-2 border">{{ $dossier->id }}</td>
                    <td class="p-2 border">{{ $dossier->client->nom }}</td>
                    <td class="p-2 border">{{ $dossier->animal->nom }}</td>
                    <td class="p-2 border">{{ $dossier->animal->espece }}</td>
                    <td class="p-2 border">{{ $dossier->traitement }}</td>
                    <td class="p-2 border">{{ $dossier->date_consultation }}</td>
                    <td class="p-2 border space-x-2">
                        <a href="{{ route('dossier_medical.show', $dossier->id) }}" class="bg-green-500 text-white px-2 py-1 rounded">Voir</a>
                        <a href="{{ route('dossier_medical.edit', $dossier->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Modifier</a>
                        <form action="{{ route('dossier_medical.destroy', $dossier->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Confirmer la suppression ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
     </div>
    <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded-lg">Retour</a>
</div>
</div>

@endsection
