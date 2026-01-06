@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h1 class="text-xl font-semibold text-gray-900 mb-4">Modifier un étudiant</h1>

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('etudiants.update', $etudiant) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">CNE</label>
                        <input name="cne" value="{{ old('cne', $etudiant->cne) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom</label>
                        <input name="nom" value="{{ old('nom', $etudiant->nom) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prénom</label>
                        <input name="prenom" value="{{ old('prenom', $etudiant->prenom) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Filière</label>
                        <input name="filiere" value="{{ old('filiere', $etudiant->filiere) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Utilisateur associé</label>
                        <select name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @if(old('user_id', $etudiant->user_id)==$user->id) selected @endif>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex items-center space-x-3">
                    <x-primary-button>Enregistrer</x-primary-button>
                    <a href="{{ route('etudiants.index') }}"><x-secondary-button>Annuler</x-secondary-button></a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
