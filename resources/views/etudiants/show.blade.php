@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h1 class="text-xl font-semibold text-gray-900 mb-4">Détails de l'étudiant</h1>

            <div class="space-y-2 text-gray-700">
                <p><span class="font-medium">ID :</span> {{ $etudiant->id }}</p>
                <p><span class="font-medium">CNE :</span> {{ $etudiant->cne }}</p>
                <p><span class="font-medium">Nom :</span> {{ $etudiant->nom }}</p>
                <p><span class="font-medium">Prénom :</span> {{ $etudiant->prenom }}</p>
                <p><span class="font-medium">Filière :</span> {{ $etudiant->filiere }}</p>
                <p><span class="font-medium">Utilisateur :</span> {{ $etudiant->user->name ?? '—' }}</p>
            </div>

            <div class="mt-6">
                <a href="{{ route('etudiants.index') }}"><x-secondary-button>Retour</x-secondary-button></a>
            </div>
        </div>
    </div>
</div>
@endsection
