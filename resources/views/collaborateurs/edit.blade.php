@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Modifier collaborateur</h1>

    <form action="{{ route('collaborateurs.update', $collaborateur->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="text" name="nom" value="{{ $collaborateur->nom }}" class="border p-2 w-full" required>
        <input type="text" name="role" value="{{ $collaborateur->role }}" class="border p-2 w-full" required>
        <input type="text" name="contact" value="{{ $collaborateur->contact }}" class="border p-2 w-full">
        <textarea name="disponibilites" class="border p-2 w-full">{{ $collaborateur->disponibilites }}</textarea>
        <textarea name="absences" class="border p-2 w-full">{{ $collaborateur->absences }}</textarea>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Mettre à jour</button>
    </form>
</div>
@endsection
