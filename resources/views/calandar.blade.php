@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📅 Agenda</h1>
        <div class="flex space-x-2">
            <select id="collaborateur-filter" class="border rounded-lg px-3 py-2">
                <option value="">Tous les collaborateurs</option>
                @foreach($collaborateurs as $collab)
                    <option value="{{ $collab->id }}">{{ $collab->nom }}</option>
                @endforeach
            </select>
            <a href="{{ route('rendezvous.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                ➕ Nouveau RDV
            </a>
        </div>
    </div>

    <div id="calendar" class="bg-white rounded-xl shadow p-4"></div>
</div>

<!-- Modal pour voir les détails du RDV -->
<div id="rdvModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-xl font-bold mb-4" id="modalTitle"></h3>
        <div id="modalContent" class="mb-4"></div>
        <div class="flex justify-end">
            <button id="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded">Fermer</button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: {
            url: '{{ route("rendezvous.calendar.data") }}',
            method: 'GET',
            extraParams: function() {
                return {
                    collaborateur_id: document.getElementById('collaborateur-filter').value
                };
            }
        },
        eventClick: function(info) {
            const event = info.event;
            document.getElementById('modalTitle').textContent = event.title;
            
            const content = `
                <p><strong>Type:</strong> ${event.extendedProps.type}</p>
                <p><strong>Statut:</strong> ${event.extendedProps.statut}</p>
                <p><strong>Collaborateur:</strong> ${event.extendedProps.collaborateur}</p>
                <p><strong>Début:</strong> ${event.start.toLocaleString('fr-FR')}</p>
                <p><strong>Fin:</strong> ${event.end.toLocaleString('fr-FR')}</p>
            `;
            
            document.getElementById('modalContent').innerHTML = content;
            document.getElementById('rdvModal').classList.remove('hidden');
        }
    });
    
    calendar.render();
    
    // Filtrer par collaborateur
    document.getElementById('collaborateur-filter').addEventListener('change', function() {
        calendar.refetchEvents();
    });
    
    // Fermer le modal
    document.getElementById('closeModal').addEventListener('click', function() {
        document.getElementById('rdvModal').classList.add('hidden');
    });
});
</script>
@endpush