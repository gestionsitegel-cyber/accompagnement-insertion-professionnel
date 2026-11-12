@extends('layouts.coach')

@section('title', 'Tableau de bord Coach')

@section('content')
<div class="space-y-6">

    {{-- En-tête de bienvenue --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-gray-900">Bienvenue, {{ Auth::user()->name }}</h2>
        <p class="mt-1 text-sm text-gray-600">Gérez votre portefeuille de bénéficiaires, planifiez vos actions de coaching et rédigez vos comptes rendus de rendez-vous.</p>
    </div>

    {{-- Grille des KPI du coach --}}
    <div class="grid gap-5 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Bénéficiaires assignés (Actifs)</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $stats['active_beneficiaries'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Actions de coaching</p>
            <p class="mt-2 text-3xl font-extrabold text-indigo-700">{{ $stats['actions_done'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-green-600">Comptes rendus rédigés</p>
            <p class="mt-2 text-3xl font-extrabold text-green-700">{{ $stats['followups_done'] }}</p>
        </div>
    </div>

    {{-- Portefeuille des bénéficiaires actifs --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
            <h3 class="text-base font-bold text-gray-900">Mon portefeuille de bénéficiaires</h3>
            <a href="{{ route('coach.beneficiaries.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Voir tout &rarr;
            </a>
        </div>

        <div class="p-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($activeAssignments as $assignment)
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900">
                            {{ $assignment->beneficiary->first_name }} {{ $assignment->beneficiary->last_name }}
                        </h4>
                        <p class="text-xs text-gray-500 mt-1">Téléphone : {{ $assignment->beneficiary->phone ?? 'Non renseigné' }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Assigné le : {{ $assignment->assigned_at?->format('d/m/Y') }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-200 flex justify-between items-center">
                        <span class="inline-flex rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">Actif</span>
                        <a href="#" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Consulter le dossier</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-6 text-center text-gray-500 italic">
                    Aucun bénéficiaire n'est actuellement assigné à votre profil.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection