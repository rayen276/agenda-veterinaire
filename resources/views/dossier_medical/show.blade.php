@extends('layouts.app')

@section('content')
<div class="p-6 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">Dossier Médical #{{ $dossier->id }}</h1>
    <p><strong>Client:</strong> {{ $dossier->client->nom }}</p>
    <p><strong>Animal:</strong> {{ $dossier->animal->nom }}</p>
    <p><strong>Espèce:</strong> {{ $dossier->animal->espece }}</p>
    <p><strong>Description:</strong> {{ $dossier->description }}</p>
    <p><strong>Traitement:</strong> {{ $dossier->traitement }}</p>
    <p><strong>Date consultation:</strong> {{ $dossier->date_consultation }}</p>

    <a href="{{ route('dossier_medical.index') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded">
        Retour
    </a>
</div>
@endsection
