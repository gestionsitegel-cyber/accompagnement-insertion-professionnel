@extends('layouts.admin')

@section('title', 'Tableau de bord Administrateur')

@section('content')
<div class="space-y-6">

    {{-- En-tête de bienvenue --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-gray-900">Bienvenue dans l'espace d'administration</h2>
        <p class="mt-1 text-sm text-gray-600">Pilotez l'activité de la plateforme, suivez l'instruction des dossiers et gérez l'affectation des coachs.</p>
    </div>

    {{-- Grille des KPI (Statistiques) --}}
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Bénéficiaires inscrits</p>
            <p class="mt-2 text-3xl font-extrabold text-gray-900">{{ $stats['total_beneficiaries'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Dossiers à instruire</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-700">{{ $stats['pending_dossiers'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-yellow-600">Dossiers en examen</p>
            <p class="mt-2 text-3xl font-extrabold text-yellow-700">{{ $stats['under_review_dossiers'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Affectations actives</p>
            <p class="mt-2 text-3xl font-extrabold text-indigo-700">{{ $stats['active_assignments'] }}</p>
        </div>
    </div>

    {{-- Section : Derniers dossiers administratifs reçus --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
            <h3 class="text-base font-bold text-gray-900">Derniers dossiers administratifs transmis</h3>
            <a href="{{ route('admin.dossiers.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Voir tout &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                    <tr>
                        <th class="px-6 py-3">Bénéficiaire</th>
                        <th class="px-6 py-3">Type de Parcours</th>
                        <th class="px-6 py-3">Date de transmission</th>
                        <th class="px-6 py-3">Statut</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($recentDossiers as $dossier)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $dossier->journey?->beneficiary?->first_name }} {{ $dossier->journey?->beneficiary?->last_name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ ucfirst(str_replace('_', ' ', $dossier->journey?->journey_type)) }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $dossier->transmitted_at?->format('d/m/Y à H:i') ?? 'Aucun' }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badges = [
                                        'transmitted' => 'bg-blue-50 text-blue-700',
                                        'under_review' => 'bg-yellow-50 text-yellow-700',
                                        'additional_information_requested' => 'bg-orange-50 text-orange-700',
                                        'processed' => 'bg-green-50 text-green-700',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $badges[$dossier->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $dossier->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-900">Instruire</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">
                                Aucun dossier administratif transmis pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection