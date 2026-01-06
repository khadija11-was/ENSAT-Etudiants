@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Liste des étudiants</h1>
            <a href="{{ route('etudiants.create') }}">
                <x-primary-button>Ajouter un étudiant</x-primary-button>
            </a>
        </div>

        <div class="bg-white shadow sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CNE</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prénom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Filière</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($etudiants as $etudiant)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $etudiant->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $etudiant->cne }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $etudiant->nom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $etudiant->prenom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $etudiant->filiere }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="inline-block">
                                        <x-secondary-button>Éditer</x-secondary-button>
                                    </a>

                                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Supprimer cet étudiant ?');">
                                        @csrf
                                        @method('DELETE')
                                        <x-danger-button>Supprimer</x-danger-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
