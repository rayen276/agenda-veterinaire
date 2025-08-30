@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Ajouter un Client</h1>

<form action="{{ route('clients.store') }}" method="POST">
    @csrf
    <label>Nom</label>
    <input type="text" name="nom" class="border p-2 w-full mb-2" required>

    <label>Prénom</label>
    <input type="text" name="prenom" class="border p-2 w-full mb-2" required>

    <label>Email</label>
    <input type="email" name="email" class="border p-2 w-full mb-2">

    <label>Téléphone</label>
    <input type="text" name="telephone" class="border p-2 w-full mb-2">

    <label>Adresse</label>
    <input type="text" name="adresse" class="border p-2 w-full mb-2">

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Ajouter</button>
</form>
@endsection
