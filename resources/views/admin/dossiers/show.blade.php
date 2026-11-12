@extends('layouts.admin')

@section('title', 'Détails du Dossier Administratif')

@section('content')
<div class="space-y-6">

    @php
        $beneficiary = $dossier->journey?->beneficiary;
        $fullName = $beneficiary ? "{$beneficiary->last_name} {$beneficiary->first_name}" : 'Aucun';
        $questionnaireName = $dossier->journey?->questionnaireVersion?->questionnaire?->name ?? 'Aucun';
    @endphp

    {{-- Retour & En-tête --}}
    <div class="flex justify-between items-center">
        <a href="{{ route('admin.dossiers.index') }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900 flex items-center gap-1">
            &larr; Retour à la liste des dossiers
        </a>
        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold 
            {{ $dossier->status === 'processed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
            Statut actuel : {{ ucfirst(str_replace('_', ' ', $dossier->status)) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Colonne principale : Infos bénéficiaire & Parcours --}}
        <div class="md:col-span-2 space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-gray-900">Informations du Bénéficiaire</h3>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 block">Nom complet</span>
                        <strong class="text-gray-900 text-sm">{{ $fullName }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Email</span>
                        <strong class="text-gray-900 text-sm">{{ $beneficiary->email ?? 'Aucun' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Parcours / Diagnostic</span>
                        <strong class="text-indigo-600 text-sm">{{ $questionnaireName }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Date de transmission</span>
                        <strong class="text-gray-900 text-sm">{{ $dossier->transmitted_at?->format('d/m/Y à H:i') ?? $dossier->created_at->format('d/m/Y à H:i') }}</strong>
                    </div>
                </div>
            </div>

            {{-- Section des détails du dossier administratif --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-gray-900">Traçabilité du Dossier</h3>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 block">Dernier changement de statut</span>
                        <strong class="text-gray-900 text-sm">{{ $dossier->last_status_changed_at?->format('d/m/Y à H:i') ?? 'Aucun changement récent' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne latérale : Moteur de Transition de Statut & Passerelle Coach --}}
        <div class="space-y-6">
            
            {{-- Formulaire de changement de statut --}}
            <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-6 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-indigo-900">Piloter le Statut du Dossier</h3>
                <p class="text-xs text-indigo-700">Faites progresser le dossier dans son cycle de vie d'accompagnement.</p>

                <form action="{{ route('admin.dossiers.status.update', $dossier) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Changer l'état du dossier</label>
                        <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
                            <option value="transmitted" {{ $dossier->status === 'transmitted' ? 'selected' : '' }}>Transmis (En attente)</option>
                            <option value="under_review" {{ $dossier->status === 'under_review' ? 'selected' : '' }}>En prise en charge (Actif / Coaching)</option>
                            <option value="additional_information_requested" {{ $dossier->status === 'additional_information_requested' ? 'selected' : '' }}>Complément d'information demandé</option>
                            <option value="processed" {{ $dossier->status === 'processed' ? 'selected' : '' }}>Traité & Clôturé définitivement</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                        Mettre à jour le statut
                    </button>
                </form>
            </div>

            {{-- Passerelle vers l'Affectation de Coach --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-3">
                <h3 class="text-base font-bold text-gray-900">Gestion du Coach & Suivi</h3>
                <p class="text-xs text-gray-500">Attribuez ou gérez l'affectation du coach rattaché à ce bénéficiaire.</p>
                <a href="{{ route('admin.coaches.index') }}" class="block text-center w-full px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-semibold rounded-lg transition">
                    Gérer les affectations de coachs
                </a>
            </div>

        </div>

    </div>

</div>
@endsection