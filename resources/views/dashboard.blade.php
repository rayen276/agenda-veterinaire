@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-white text-gray-800 flex flex-col p-6 shadow-lg">
        <div class="flex items-center mb-10">
            <span class="text-2xl font-bold text-blue-600">Mon App</span>
        </div>

        <button class="mb-8 px-4 py-2 bg-blue-600 text-white font-medium rounded-xl shadow hover:bg-blue-700 transition">
           agenda.vet
        </button>

        <nav class="flex-1">
            <ul class="space-y-3">
                <li><a href="{{ route('rendezvous.index') }}" class="flex items-center p-2 rounded-xl hover:bg-blue-100 hover:text-blue-600 transition"><span class="ml-2">Rendez-vous</span> </a></li>
                <li><a href="{{ route('clients.index') }}" class="flex items-center p-2 rounded-xl hover:bg-blue-100 hover:text-blue-600 transition"> <span class="ml-2">Clients</span></a></li>
                <li><a href="{{ route('collaborateurs.index') }}" class="flex items-center p-2 rounded-xl hover:bg-blue-100 hover:text-blue-600 transition"><span class="ml-2">Collaborateurs</span></a></li>
                <li><a href="{{ route('dossier_medical.index') }}" class="flex items-center p-2 rounded-xl hover:bg-blue-100 hover:text-blue-600 transition"><span class="ml-2">dossier</span> </a></li>
                <li><a href="{{ route('notifications.index') }}" class="flex items-center p-2 rounded-xl hover:bg-blue-100 hover:text-blue-600 transition"><span class="ml-2">Notifications</span> </a></li>
                <li><a href="#" class="flex items-center p-2 rounded-xl hover:bg-blue-100 hover:text-blue-600 transition"><span class="ml-2">Logout</span></a></li>
                
                 
            </ul>
        </nav>
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-8 overflow-y-auto">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800"><i class="fi fi-br-chart-line-up">Tableau de bord</i> </h1>
            <div class="flex gap-2">
                @foreach (['jour','semaine','mois','annee'] as $p)
                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="periode" value="{{ $p }}">
                        <button class="px-3 py-1 rounded-lg border text-sm {{ $periode === $p ? 'bg-blue-600 text-white' : 'hover:bg-blue-100' }}">
                            {{ ucfirst($p) }}
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-blue-400 text-white p-6 rounded-2xl shadow text-center">
                <h2 class="text-lg font-semibold">Clients</h2>
                <p class="text-3xl font-bold mt-2">{{ $clientsCount }}</p>
            </div>
            <div class="bg-gradient-to-r from-green-600 to-green-400 text-white p-6 rounded-2xl shadow text-center">
                <h2 class="text-lg font-semibold">Collaborateurs</h2>
                <p class="text-3xl font-bold mt-2">{{ $collaborateursCount }}</p>
            </div>
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-300 text-white p-6 rounded-2xl shadow text-center">
                <h2 class="text-lg font-semibold">Rendez-vous</h2>
                <p class="text-3xl font-bold mt-2">{{ $rendezvousCount }}</p>
            </div>
            <div class="bg-gradient-to-r from-red-600 to-red-400 text-white p-6 rounded-2xl shadow text-center">
                <h2 class="text-lg font-semibold">Notifications</h2>
                <p class="text-3xl font-bold mt-2">{{ $notificationsCount }}</p>
            </div>
        </div>

        <!-- Rendez-vous par période -->
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <h2 class="font-semibold text-gray-700 mb-4">📅 Rendez-vous par période</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                <div class="bg-blue-50 p-4 rounded-xl">
                    <p class="font-semibold">Aujourd'hui</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $rdvToday }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-xl">
                    <p class="font-semibold">Cette semaine</p>
                    <p class="text-2xl font-bold text-green-600">{{ $rdvWeek }}</p>
                </div>
                <div class="bg-yellow-50 p-4 rounded-xl">
                    <p class="font-semibold">Ce mois</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $rdvMonth }}</p>
                </div>
                <div class="bg-red-50 p-4 rounded-xl">
                    <p class="font-semibold">Cette année</p>
                    <p class="text-2xl font-bold text-red-600">{{ $rdvYear }}</p>
                </div>
            </div>
        </div>

        

            
                
        

    <!-- 🔹 Planning (ajouté en haut) -->
        <div class="overflow-x-auto w-full max-w-5xl mb-10">
            <div class="p-6 bg-white rounded-xl shadow">
                <h1 class="text-2xl font-bold mb-4">📅 Planning des rendez-vous</h1>
                <div id='calendar' class="w-full"></div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var calendarEl = document.getElementById('calendar');

                    var calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'timeGridWeek',
                        locale: 'fr',
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                        },
                        events: '{{ route('planning.data') }}',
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

        <div class="mt-auto">
        <a href="{{ route('rendezvous.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow w-full text-center">
           + Créer un RDV
        </a>
    </div>

        

        

    


        <!-- Liste des rendez-vous filtrés -->
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <h2 class="font-semibold text-gray-700 mb-4">📌 Rendez-vous ({{ ucfirst($periode) }})</h2>
            @if($rendezvous->isEmpty())
                <p class="text-gray-500">Aucun rendez-vous trouvé pour cette période.</p>
            @else
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="p-2 text-left">Date</th>
                            <th class="p-2 text-left">Client</th>
                            <th class="p-2 text-left">Animal</th>
                            <th class="p-2 text-left">Objet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rendezvous as $rdv)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-2">{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y H:i') }}</td>
                                <td class="p-2">{{ $rdv->client->nom ?? '-' }}</td>
                                <td class="p-2">{{ $rdv->animal->nom ?? '-' }}</td>
                                <td class="p-2">{{ $rdv->objet ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </main>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush
