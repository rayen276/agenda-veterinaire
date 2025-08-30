@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-3xl font-bold mb-6 text-gray-800 flex items-center gap-2">
            <i class="fas fa-user-edit text-blue-600"></i>
            Modifier le client
        </h2>

        <form method="POST" action="{{ route('clients.update', $client->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $client->nom) }}" required
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                </div>

                <!-- Prénom -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Prénom</label>
                    <input type="text" name="prenom" value="{{ old('prenom', $client->prenom) }}" required
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                </div>

                <!-- Email -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Email</label>
                    <input type="email" name="email" value="{{ old('email', $client->email) }}"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                </div>

                <!-- Téléphone -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                </div>

                <!-- Latitude -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Latitude</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $client->latitude) }}"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                </div>

                <!-- Longitude -->
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-600">Longitude</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $client->longitude) }}"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-8 flex flex-col md:flex-row justify-between gap-4">
                <a href="{{ route('clients.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Annuler
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center px-6 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition shadow-md">
                    <i class="fas fa-save mr-2"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
