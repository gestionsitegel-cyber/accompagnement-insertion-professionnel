
@extends('layouts.admin')

@section('title', 'Détails du Dossier Administratif')

@section('content')
<div class="space-y-4">

    @php
        $beneficiary = $dossier->journey?->beneficiary;
        $fullName = $beneficiary ? "{$beneficiary->last_name} {$beneficiary->first_name}" : 'Aucun';
        $questionnaireName = $dossier->journey?->questionnaireVersion?->questionnaire?->name ?? 'Aucun';
    @endphp

    {{-- Retour & En-tête --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.dossiers.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-muted transition hover:text-primary-dark">
            &larr; Retour à la liste des dossiers
        </a>
        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
            {{ $dossier->status === 'processed' ? 'bg-green-100 text-green-800' : 'bg-primary-light text-primary-dark' }}">
            Statut actuel : {{ ucfirst(str_replace('_', ' ', $dossier->status)) }}
        </span>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        {{-- Colonne principale : Infos bénéficiaire & Parcours --}}
        <div class="space-y-4 md:col-span-2">
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
                <h3 class="border-b border-border pb-3 text-sm font-bold text-text">Informations du Bénéficiaire</h3>
                <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                    <div>
                        <span class="mb-1 block text-muted">Nom complet</span>
                        <strong class="text-sm text-text">{{ $fullName }}</strong>
                    </div>
                    <div>
                        <span class="mb-1 block text-muted">Email</span>
                        <strong class="text-sm text-text">{{ $beneficiary->email ?? 'Aucun' }}</strong>
                    </div>
                    <div>
                        <span class="mb-1 block text-muted">Parcours / Diagnostic</span>
                        <strong class="text-sm text-primary-dark">{{ $questionnaireName }}</strong>
                    </div>
                    <div>
                        <span class="mb-1 block text-muted">Date de transmission</span>
                        <strong class="text-sm text-text">{{ $dossier->transmitted_at?->format('d/m/Y à H:i') ?? $dossier->created_at->format('d/m/Y à H:i') }}</strong>
                    </div>
                </div>
            </div>

            {{-- Section des détails du dossier administratif --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
                <h3 class="border-b border-border pb-3 text-sm font-bold text-text">Traçabilité du Dossier</h3>
                <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                    <div>
                        <span class="mb-1 block text-muted">Dernier changement de statut</span>
                        <strong class="text-sm text-text">{{ $dossier->last_status_changed_at?->format('d/m/Y à H:i') ?? 'Aucun changement récent' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne latérale : Moteur de Transition de Statut & Passerelle Coach --}}
        <div class="space-y-4">

            {{-- Formulaire de changement de statut --}}
            <div class="space-y-3 rounded-2xl border border-primary/20 bg-primary-light/50 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-primary-dark">Piloter le Statut du Dossier</h3>
                <p class="text-xs text-muted">Faites progresser le dossier dans son cycle de vie d'accompagnement.</p>

                <form action="{{ route('admin.dossiers.status.update', $dossier) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-text">Changer l'état du dossier</label>
                        <select name="status" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="transmitted" {{ $dossier->status === 'transmitted' ? 'selected' : '' }}>Transmis (En attente)</option>
                            <option value="under_review" {{ $dossier->status === 'under_review' ? 'selected' : '' }}>En prise en charge (Actif / Coaching)</option>
                            <option value="additional_information_requested" {{ $dossier->status === 'additional_information_requested' ? 'selected' : '' }}>Complément d'information demandé</option>
                            <option value="processed" {{ $dossier->status === 'processed' ? 'selected' : '' }}>Traité & Clôturé définitivement</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                        Mettre à jour le statut
                    </button>
                </form>
            </div>

            {{-- Passerelle vers l'Affectation de Coach --}}
            <div class="space-y-3 rounded-2xl border border-border bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-text">Gestion du Coach & Suivi</h3>
                <p class="text-xs text-muted">Attribuez ou gérez l'affectation du coach rattaché à ce bénéficiaire.</p>
                <a href="{{ route('admin.coaches.index') }}" class="block w-full rounded-lg border border-border bg-background px-3 py-2 text-center text-xs font-semibold text-text transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">
                    Gérer les affectations de coachs
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
