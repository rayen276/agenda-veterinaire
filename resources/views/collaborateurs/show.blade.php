@extends('layouts.app')

@section('content')
<div class="p-6 flex flex-col items-center">

    <!-- Informations du collaborateur -->
    <div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-4 text-center">
            👤 {{ $collaborateur->nom }}
        </h1>

        <div class="space-y-2 text-gray-700">
            <p><span class="font-semibold">Rôle :</span> {{ $collaborateur->role }}</p>
            <p><span class="font-semibold">Contact :</span> {{ $collaborateur->contact }}</p>
            <p><span class="font-semibold">Disponibilités :</span> {{ $collaborateur->disponibilites ?? 'Non définies' }}</p>
            <p><span class="font-semibold">Absences :</span> {{ $collaborateur->absences ?? 'Aucune' }}</p>
        </div>
    </div>

    <!-- Sélection de la date de départ -->
    <form method="GET" class="mb-4 flex items-center gap-2">
        <label for="start">Commencer le :</label>
        <input type="date" id="start" name="start" value="{{ $startDate->format('Y-m-d') }}" class="border p-2 rounded-lg">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Afficher</button>
    </form>

    <!-- Planning -->
    <div class="overflow-x-auto w-full max-w-5xl">
        
                                       <div class="p-6 bg-white rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">📅 Planning des rendez-vous</h1>

    <div id='calendar'></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek', // Vue semaine comme Google Calendar
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: '{{ route('planning.data') }}', // API Laravel
    });

    calendar.render();
});
</script>

    </div>

    <!-- Notifications -->
    @if(isset($notifications) && $notifications->count())
        <div class="mt-8 w-full max-w-3xl bg-white shadow-xl rounded-2xl p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">🔔 Notifications</h2>
            <ul class="space-y-2 text-gray-700">
                @foreach($notifications as $note)
                    <li class="border-l-4 border-blue-500 pl-3">
                        <span class="font-semibold">{{ \Carbon\Carbon::parse($note->created_at)->format('d/m/Y H:i') }}:</span>
                        {{ $note->message }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Retour -->
    <div class="mt-6">
        <a href="{{ route('collaborateurs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow">
            🔙 Retour
        </a>
    </div>

</div>
@endsection
