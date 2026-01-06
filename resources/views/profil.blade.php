@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Mon profil</h1>

        <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
            <h2 class="text-lg font-medium text-gray-800">Utilisateur</h2>
            <div class="mt-3 text-gray-700">
                <p><span class="font-medium">Nom :</span> {{ $user->name }}</p>
                <p><span class="font-medium">Email :</span> {{ $user->email }}</p>
            </div>
        </div>

        @if($etudiant)
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-800">Informations étudiant</h2>
            <div class="mt-3 text-gray-700 space-y-1">
                <p><span class="font-medium">CNE :</span> {{ $etudiant->cne }}</p>
                <p><span class="font-medium">Nom :</span> {{ $etudiant->nom }}</p>
                <p><span class="font-medium">Prénom :</span> {{ $etudiant->prenom }}</p>
                <p><span class="font-medium">Filière :</span> {{ $etudiant->filiere ?? '—' }}</p>
            </div>
        </div>
        @else
        <div class="bg-blue-50 border border-blue-100 text-blue-700 rounded p-4">Aucun profil étudiant associé à cet utilisateur.</div>
        @endif
    </div>
</div>
@endsection
