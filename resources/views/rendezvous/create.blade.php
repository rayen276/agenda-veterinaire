@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">+ Nouveau Rendez-vous</h1>

    <form action="{{ route('rendezvous.store') }}" method="POST" class="bg-white rounded-xl shadow p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date et Heure</label>
                <input type="datetime-local" name="date_heure" value="{{ old('date_heure') }}" 
                       class="w-full border rounded-lg p-2" required>
                @error('date_heure') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full border rounded-lg p-2" required>
                    <option value="">Sélectionner un type</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="statut" class="w-full border rounded-lg p-2" required>
                    @foreach($statuts as $statut)
                        <option value="{{ $statut }}" {{ old('statut') == $statut ? 'selected' : '' }}>{{ $statut }}</option>
                    @endforeach
                </select>
                @error('statut') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                <select name="client_id" id="client-select" class="w-full border rounded-lg p-2" required>
                    <option value="">Sélectionner un client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->nom }} {{ $client->prenom }}
                        </option>
                    @endforeach
                </select>
                @error('client_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Animal (optionnel)</label>
                <select name="animal_id" id="animal-select" class="w-full border rounded-lg p-2">
                    <option value="">Sélectionner un animal</option>
                    <!-- Chargé dynamiquement via JavaScript -->
                </select>
                @error('animal_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Collaborateur</label>
                <select name="collaborateur_id" class="w-full border rounded-lg p-2" required>
                    <option value="">Sélectionner un collaborateur</option>
                    @foreach($collaborateurs as $collab)
                        <option value="{{ $collab->id }}" {{ old('collaborateur_id') == $collab->id ? 'selected' : '' }}>
                            {{ $collab->nom }}
                        </option>
                    @endforeach
                </select>
                @error('collaborateur_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="3" class="w-full border rounded-lg p-2">{{ old('notes') }}</textarea>
                @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="mt-6 flex justify-end">
            <a href="{{ route('rendezvous.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg mr-2">Annuler</a>
            <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded-lg">Créer</button>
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
        
        // Réinitialiser le select animal
        animalSelect.innerHTML = '<option value="">Sélectionner un animal</option>';
        
        if (clientId) {
            // Charger les animaux du client sélectionné
            fetch(`/api/clients/${clientId}/animals`)
                .then(response => response.json())
                .then(animals => {
                    animals.forEach(animal => {
                        const option = document.createElement('option');
                        option.value = animal.id;
                        option.textContent = animal.nom;
                        animalSelect.appendChild(option);
                    });
                });
        }
    });
    
    // Précharger les animaux si un client est déjà sélectionné (en cas d'erreur de validation)
    @if(old('client_id'))
    fetch(`/api/clients/{{ old('client_id') }}/animals`)
        .then(response => response.json())
        .then(animals => {
            animals.forEach(animal => {
                const option = document.createElement('option');
                option.value = animal.id;
                option.textContent = animal.nom;
                if (animal.id == {{ old('animal_id', 0) }}) {
                    option.selected = true;
                }
                animalSelect.appendChild(option);
            });
        });
    @endif
});
</script>
@endpush
@endsection