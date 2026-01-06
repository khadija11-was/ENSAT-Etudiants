<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900">Bienvenue</h3>
                    <p class="mt-2 text-gray-700">Vous êtes connecté en tant que <strong>{{ $user->name ?? auth()->user()->name }}</strong></p>
                </div>

                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900">Résumé</h3>
                    <div class="mt-4">
                        @php $etudiant = $user->etudiant ?? auth()->user()->etudiant ?? null; @endphp

                        @if($etudiant)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="p-4 bg-white border rounded shadow-sm">
                                    <p class="text-sm text-gray-500">CNE</p>
                                    <p class="mt-1 font-medium text-gray-800">{{ $etudiant->cne }}</p>
                                </div>
                                <div class="p-4 bg-white border rounded shadow-sm">
                                    <p class="text-sm text-gray-500">Nom</p>
                                    <p class="mt-1 font-medium text-gray-800">{{ $etudiant->nom }}</p>
                                </div>
                                <div class="p-4 bg-white border rounded shadow-sm">
                                    <p class="text-sm text-gray-500">Prénom</p>
                                    <p class="mt-1 font-medium text-gray-800">{{ $etudiant->prenom }}</p>
                                </div>
                                <div class="p-4 bg-white border rounded shadow-sm">
                                    <p class="text-sm text-gray-500">Filière</p>
                                    <p class="mt-1 font-medium text-gray-800">{{ $etudiant->filiere ?? '—' }}</p>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-600">Aucun profil étudiant associé à votre compte.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
