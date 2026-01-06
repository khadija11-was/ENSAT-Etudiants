@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-4">Bienvenue {{ $user->name }}</h1>

        <div class="bg-white shadow sm:rounded-lg p-6">
            @if($etudiant)
                <p class="text-sm text-gray-500">Nom</p>
                <p class="font-medium text-gray-800 mb-3">{{ $etudiant->nom }}</p>

                <p class="text-sm text-gray-500">Prénom</p>
                <p class="font-medium text-gray-800 mb-3">{{ $etudiant->prenom }}</p>

                <p class="text-sm text-gray-500">Filière</p>
                <p class="font-medium text-gray-800">{{ $etudiant->filiere ?? '—' }}</p>
            @else
                <p class="text-gray-600">Aucun profil étudiant associé à votre compte.</p>
            @endif
        </div>
    </div>
</div>
@endsection
