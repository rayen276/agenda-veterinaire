@extends('layouts.app')

@section('content')
<div class="p-6">

    <!-- Titre et Ajouter -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-4 sm:mb-0">👥 Collaborateurs</h1>
        <a href="{{ route('collaborateurs.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-lg shadow transition">
           + Ajouter
        </a>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 mb-4 rounded-lg">{{ session('success') }}</div>
    @endif

    <!-- Table responsive -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-3 text-left">Nom</th>
                    <th class="border px-4 py-3 text-left">Rôle</th>
                    <th class="border px-4 py-3 text-left">Contact</th>
                    <th class="border px-4 py-3 text-left">Disponibilités</th>
                    <th class="border px-4 py-3 text-left">Absences</th>
                    <th class="border px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @foreach($collaborateurs as $collaborateur)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">{{ $collaborateur->nom }}</td>
                    <td class="border px-4 py-2">{{ $collaborateur->role }}</td>
                    <td class="border px-4 py-2">{{ $collaborateur->contact }}</td>
                    <td class="border px-4 py-2">{{ $collaborateur->disponibilites ?? 'Non définies' }}</td>
                    <td class="border px-4 py-2">{{ $collaborateur->absences ?? 'Aucune' }}</td>
                    <td class="border px-4 py-2 text-center space-x-2">
                        <a href="{{ route('collaborateurs.show', $collaborateur->id) }}" 
                           class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm shadow">Voir</a>
                        <a href="{{ route('collaborateurs.edit', $collaborateur->id) }}" 
                           class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm shadow">Modifier</a>
                        <form action="{{ route('collaborateurs.destroy', $collaborateur->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm shadow"
                                    onclick="return confirm('Voulez-vous vraiment supprimer ce collaborateur ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(method_exists($collaborateurs, 'links'))
    <div class="mt-4">
        {{ $collaborateurs->links() }}
    </div>
    @endif

    <!-- Bouton retour -->
    <div class="mt-6 text-center">
        <a href="{{ route('dashboard') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow transition">
           🔙 Retour
        </a>
    </div>

</div>
@endsection
