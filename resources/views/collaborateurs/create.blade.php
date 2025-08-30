@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Ajouter collaborateur</h1>

    <form action="{{ route('collaborateurs.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="text" name="nom" placeholder="Nom" class="border p-2 w-full" required>
        <input type="text" name="role" placeholder="Rôle" class="border p-2 w-full" required>
        <input type="text" name="contact" placeholder="Contact" class="border p-2 w-full">
        <textarea name="disponibilites" placeholder="Disponibilités" class="border p-2 w-full"></textarea>
        <textarea name="absences" placeholder="Absences" class="border p-2 w-full"></textarea>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Ajouter</button>
    </form>
</div>
@endsection
