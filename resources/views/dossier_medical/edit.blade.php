@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">✏️ Modifier Dossier Médical</h1>

    <form action="{{ route('dossier_medical.update', $dossier->id) }}" method="POST" class="bg-white rounded-xl shadow p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                <select name="client_id" id="client-select" class="w-full border rounded-lg p-2" required>
                    <option value="">Sélectionner un client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ $dossier->client_id == $client->id ? 'selected' : '' }}>
                            {{ $client->nom }} {{ $client->prenom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Animal</label>
                <select name="animal_id" id="animal-select" class="w-full border rounded-lg p-2" required>
                    <option value="{{ $dossier->animal->id }}">{{ $dossier->animal->nom }}</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Traitement</label>
                <input type="text" name="traitement" value="{{ $dossier->traitement }}" class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date Consultation</label>
                <input type="date" name="date_consultation" value="{{ $dossier->date_consultation }}" class="w-full border rounded-lg p-2" required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded-lg p-2">{{ $dossier->description }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('dossier_medical.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg mr-2">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Mettre à jour</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const clientSelect = document.getElementById('client-select');
    const animalSelect = document.getElementById('animal-select');

    clientSelect.addEventListener('change', function() {
        const clientId = this.value;
        animalSelect.innerHTML = '<option value="">Sélectionner un animal</option>';

        if (clientId) {
            fetch(`/api/clients/${clientId}/animals`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(animal => {
                        const opt = document.createElement('option');
                        opt.value = animal.id;
                        opt.textContent = animal.nom;
                        animalSelect.appendChild(opt);
                    });
                });
        }
    });
});
</script>
@endpush
@endsection
