@extends('layouts.admin')

@section('title', 'Détails du Dossier Administratif')

@section('content')
<div class="space-y-4">

    @php
        $beneficiary = $dossier->journey?->beneficiary;
        $journey = $dossier->journey;

        $fullName = $beneficiary
            ? "{$beneficiary->last_name} {$beneficiary->first_name}"
            : 'Aucun';

        $questionnaireName = $journey?->questionnaireVersion?->questionnaire?->name ?? 'Aucun';

        $followUps = $journey?->followUps ?? collect();
        $coachingActions = $journey?->coachingActions ?? collect();
        $reports = $journey?->reports ?? collect();

        $statusLabels = [
            'planned' => 'Planifiée',
            'completed' => 'Terminée',
            'cancelled' => 'Annulée',
        ];

        $actionTypeLabels = [
            'FORMATION' => 'Formation',
            'COACHING' => 'Coaching',
            'ACCOMPAGNEMENT' => 'Accompagnement',
            'ORIENTATION' => 'Orientation',
            'SUIVI' => 'Suivi',
        ];

        $detailedFollowUps = $followUps->filter(function ($followUp) {
            return filled($followUp->observation)
                || filled($followUp->progress)
                || filled($followUp->difficulties)
                || filled($followUp->next_actions);
        });
    @endphp

    {{-- Retour et en-tête --}}
    <div class="flex flex-wrap items-center justify-between gap-3">

        <a href="{{ route('admin.dossiers.index') }}"
           class="inline-flex items-center gap-1 text-xs font-semibold text-muted transition hover:text-primary-dark">
            &larr; Retour à la liste des dossiers
        </a>

        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
            {{ $dossier->status === 'processed'
                ? 'bg-green-100 text-green-800'
                : 'bg-primary-light text-primary-dark' }}">
            Statut actuel : {{ ucfirst(str_replace('_', ' ', $dossier->status)) }}
        </span>

    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        {{-- COLONNE PRINCIPALE --}}
        <div class="space-y-4 md:col-span-2">

            {{-- Informations du bénéficiaire --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="border-b border-border pb-3 text-sm font-bold text-text">
                    Informations du Bénéficiaire
                </h3>

                <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">

                    <div>
                        <span class="mb-1 block text-muted">Nom complet</span>
                        <strong class="text-sm text-text">{{ $fullName }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-muted">Email</span>
                        <strong class="text-sm text-text">{{ $beneficiary?->email ?? 'Aucun' }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-muted">Téléphone</span>
                        <strong class="text-sm text-text">{{ $beneficiary?->phone ?? 'Aucun' }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-muted">Ville</span>
                        <strong class="text-sm text-text">{{ $beneficiary?->city ?? 'Aucune' }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-muted">Parcours / Diagnostic</span>
                        <strong class="text-sm text-primary-dark">{{ $questionnaireName }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-muted">Date de transmission</span>
                        <strong class="text-sm text-text">
                            {{ $dossier->transmitted_at?->format('d/m/Y à H:i') ?? $dossier->created_at?->format('d/m/Y à H:i') ?? 'Aucune' }}
                        </strong>
                    </div>

                </div>
            </div>

            {{-- Traçabilité administrative --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="border-b border-border pb-3 text-sm font-bold text-text">
                    Traçabilité du Dossier
                </h3>

                <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">

                    <div>
                        <span class="mb-1 block text-muted">Dernier changement de statut</span>
                        <strong class="text-sm text-text">
                            {{ $dossier->last_status_changed_at?->format('d/m/Y à H:i') ?? 'Aucun changement récent' }}
                        </strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-muted">Date de création du dossier</span>
                        <strong class="text-sm text-text">
                            {{ $dossier->created_at?->format('d/m/Y à H:i') ?? 'Aucune' }}
                        </strong>
                    </div>

                </div>
            </div>

            {{-- ACTIVITÉS ET ACCOMPAGNEMENT --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">

                    <h3 class="text-sm font-bold text-text">
                        Activités et accompagnement
                    </h3>

                    <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary-dark">
                        {{ $coachingActions->count() }} action(s)
                    </span>

                </div>

                @forelse($coachingActions as $action)

                    <details class="group overflow-hidden rounded-xl border border-border bg-white">

                        <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 p-4 transition hover:bg-primary-light/40 [&::-webkit-details-marker]:hidden">

                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary-dark">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </span>

                                <div class="min-w-0">
                                    <h4 class="truncate text-sm font-bold text-text">
                                        {{ $action->title ?: 'Action sans titre' }}
                                    </h4>
                                    <p class="mt-1 text-xs text-muted">
                                        {{ $actionTypeLabels[$action->action_type] ?? $action->action_type ?? 'Type non renseigné' }}
                                        ·
                                        {{ $action->action_date?->format('d/m/Y') ?? 'Date non renseignée' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                @if($action->status)
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold
                                        {{ $action->status === 'completed'
                                            ? 'bg-green-100 text-green-800'
                                            : ($action->status === 'cancelled'
                                                ? 'bg-red-100 text-red-700'
                                                : 'bg-amber-100 text-amber-800') }}">
                                        {{ $statusLabels[$action->status] ?? ucfirst(str_replace('_', ' ', $action->status)) }}
                                    </span>
                                @endif

                                <svg class="h-4 w-4 text-muted transition-transform duration-200 group-open:rotate-180"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>

                        </summary>

                        <div class="space-y-3 border-t border-border bg-background p-4">

                            @if($action->description)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Description</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $action->description }}
                                    </p>
                                </div>
                            @endif

                            @if($action->notes)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Notes</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $action->notes }}
                                    </p>
                                </div>
                            @endif

                            @if(!empty($action->metadata))
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Informations complémentaires</p>
                                    <div class="space-y-1 rounded-lg border border-border bg-white p-3">
                                        @foreach($action->metadata as $key => $value)
                                            @if(is_scalar($value) && filled($value))
                                                <p class="text-xs text-text">
                                                    <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $key)) }} :</span>
                                                    {{ $value }}
                                                </p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="border-t border-border pt-3 text-xs text-muted">
                                Coach responsable :
                                <strong class="text-text">
                                    {{ $action->coach?->name ?? 'Non renseigné' }}
                                </strong>
                            </div>

                        </div>

                    </details>

                @empty
                    <div class="rounded-xl border border-dashed border-border p-6 text-center">
                        <p class="text-sm font-medium text-text">Aucune action de coaching enregistrée.</p>
                        <p class="mt-1 text-xs text-muted">Les actions réalisées par les coachs apparaîtront ici.</p>
                    </div>
                @endforelse


            </div>

            {{-- SUIVIS ET COMPTES RENDUS --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">

                    <div>
                        <h3 class="text-sm font-bold text-text">
                            Suivis et comptes rendus
                        </h3>

                        <p class="mt-1 text-xs text-muted">
                            Historique des suivis et observations enregistrés par les coachs.
                        </p>
                    </div>

                    <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary-dark">
                        {{ $followUps->count() }} suivi(s)
                    </span>

                </div>


                @forelse($followUps as $followUp)

                    <details class="group overflow-hidden rounded-xl border border-border bg-white">

                        <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 p-4 transition hover:bg-primary-light/40 [&::-webkit-details-marker]:hidden">

                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary-dark">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                    </svg>
                                </span>

                                <div class="min-w-0">
                                    <h4 class="truncate text-sm font-bold text-text">
                                        {{ $followUp->subject ?: 'Suivi sans sujet' }}
                                    </h4>
                                    <p class="mt-1 text-xs text-muted">
                                        {{ $followUp->follow_up_date?->format('d/m/Y') ?? 'Date non renseignée' }}
                                        ·
                                        {{ $actionTypeLabels[$followUp->action_type] ?? $followUp->action_type ?? 'Type non renseigné' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                @if($followUp->status)
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold
                                        {{ $followUp->status === 'completed'
                                            ? 'bg-green-100 text-green-800'
                                            : ($followUp->status === 'cancelled'
                                                ? 'bg-red-100 text-red-700'
                                                : 'bg-amber-100 text-amber-800') }}">
                                        {{ $statusLabels[$followUp->status] ?? ucfirst(str_replace('_', ' ', $followUp->status)) }}
                                    </span>
                                @endif

                                <svg class="h-4 w-4 text-muted transition-transform duration-200 group-open:rotate-180"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>

                        </summary>

                        <div class="space-y-3 border-t border-border bg-background p-4">

                            @if($followUp->objective)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Objectif du suivi</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $followUp->objective }}
                                    </p>
                                </div>
                            @endif

                            @if($followUp->observation)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Observations / Compte rendu</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $followUp->observation }}
                                    </p>
                                </div>
                            @endif

                            @if($followUp->progress)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Progression constatée</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $followUp->progress }}
                                    </p>
                                </div>
                            @endif

                            @if($followUp->difficulties)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Difficultés rencontrées</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $followUp->difficulties }}
                                    </p>
                                </div>
                            @endif

                            @if($followUp->next_actions)
                                <div>
                                    <p class="mb-1 text-xs font-semibold text-muted">Prochaines actions</p>
                                    <p class="whitespace-pre-line text-xs leading-5 text-text">
                                        {{ $followUp->next_actions }}
                                    </p>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 gap-3 border-t border-border pt-3 sm:grid-cols-2">

                                <div>
                                    <p class="text-xs text-muted">Prochain suivi prévu</p>
                                    <strong class="text-xs text-text">
                                        {{ $followUp->next_follow_up_date?->format('d/m/Y') ?? 'Non programmé' }}
                                    </strong>
                                </div>

                                <div>
                                    <p class="text-xs text-muted">Coach responsable</p>
                                    <strong class="text-xs text-text">
                                        {{ $followUp->coach?->name ?? 'Non renseigné' }}
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </details>

                @empty
                    <div class="rounded-xl border border-dashed border-border p-6 text-center">
                        <p class="text-sm font-medium text-text">Aucun suivi enregistré.</p>
                        <p class="mt-1 text-xs text-muted">Les comptes rendus des coachs apparaîtront ici.</p>
                    </div>
                @endforelse


            </div>

            {{-- RAPPORTS --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">

                    <div>
                        <h3 class="text-sm font-bold text-text">
                            Rapports d'accompagnement
                        </h3>

                        <p class="mt-1 text-xs text-muted">
                            Rapports rédigés et enregistrés dans l'espace Coach.
                        </p>
                    </div>

                    <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary-dark">
                        {{ $reports->count() }} rapport(s)
                    </span>

                </div>


@forelse($reports as $report)

    <details class="group overflow-hidden rounded-xl border border-border bg-white">

        <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 p-4 transition hover:bg-primary-light/40 [&::-webkit-details-marker]:hidden">

            <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary-dark">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414 0L19 8.414A2 2 0 0119 9.828V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>

                <div class="min-w-0">
                    <h4 class="truncate text-sm font-bold text-text">
                        {{ $report->title ?: 'Rapport sans titre' }}
                    </h4>
                    <p class="mt-1 text-xs text-muted">
                        {{ $report->report_type ?? 'Type non renseigné' }}
                        ·
                        {{ $report->generated_at?->format('d/m/Y à H:i') ?? 'Date non renseignée' }}
                    </p>
                </div>
            </div>

            <svg class="h-4 w-4 shrink-0 text-muted transition-transform duration-200 group-open:rotate-180"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>

        </summary>

        <div class="space-y-3 border-t border-border bg-background p-4">

            @if($report->content)
                <div>
                    <p class="mb-1 text-xs font-semibold text-muted">Contenu du rapport</p>
                    <div class="whitespace-pre-line rounded-lg border border-border bg-white p-3 text-xs leading-6 text-text">
                        {{ $report->content }}
                    </div>
                </div>
            @else
                <p class="text-xs italic text-muted">
                    Aucun contenu renseigné pour ce rapport.
                </p>
            @endif

            <div class="grid grid-cols-1 gap-3 border-t border-border pt-3 sm:grid-cols-2">

                <div>
                    <p class="text-xs text-muted">Auteur du rapport</p>
                    <strong class="text-xs text-text">
                        {{ $report->generatedBy?->name ?? 'Non renseigné' }}
                    </strong>
                </div>

                <div>
                    <p class="text-xs text-muted">Format indiqué</p>
                    <strong class="text-xs text-text">
                        {{ $report->format ?? 'Non renseigné' }}
                    </strong>
                </div>

            </div>

        </div>

    </details>

@empty
    <div class="rounded-xl border border-dashed border-border p-6 text-center">
        <p class="text-sm font-medium text-text">Aucun rapport enregistré.</p>
        <p class="mt-1 text-xs text-muted">Les rapports rédigés par les coachs apparaîtront ici.</p>
    </div>
@endforelse


            </div>

        </div>

        {{-- COLONNE LATÉRALE --}}
        <div class="space-y-4">

            {{-- Changement du statut --}}
            <div class="space-y-3 rounded-2xl border border-primary/20 bg-primary-light/50 p-5 shadow-sm">

                <h3 class="text-sm font-bold text-primary-dark">
                    Piloter le Statut du Dossier
                </h3>

                <p class="text-xs text-muted">
                    Faites progresser le dossier dans son cycle de vie d'accompagnement.
                </p>

                <form action="{{ route('admin.dossiers.status.update', $dossier) }}"
                      method="POST"
                      class="space-y-3">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-text">
                            Changer l'état du dossier
                        </label>

                        <select name="status" required
                                class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">

                            <option value="transmitted" {{ $dossier->status === 'transmitted' ? 'selected' : '' }}>
                                Transmis (En attente)
                            </option>

                            <option value="under_review" {{ $dossier->status === 'under_review' ? 'selected' : '' }}>
                                En prise en charge (Actif / Coaching)
                            </option>

                            <option value="additional_information_requested" {{ $dossier->status === 'additional_information_requested' ? 'selected' : '' }}>
                                Complément d'information demandé
                            </option>

                            <option value="processed" {{ $dossier->status === 'processed' ? 'selected' : '' }}>
                                Traité & Clôturé définitivement
                            </option>

                        </select>
                    </div>

                    <button type="submit"
                            class="w-full rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                        Mettre à jour le statut
                    </button>

                </form>

            </div>

            {{-- Gestion du coach --}}
            <div class="space-y-3 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="text-sm font-bold text-text">
                    Gestion du Coach & Suivi
                </h3>

                <p class="text-xs text-muted">
                    Attribuez ou gérez l'affectation du coach rattaché à ce bénéficiaire.
                </p>

                <a href="{{ route('admin.coaches.index') }}"
                   class="block w-full rounded-lg border border-border bg-background px-3 py-2 text-center text-xs font-semibold text-text transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">

                    Gérer les affectations de coachs

                </a>

            </div>

            {{-- Résumé de l'accompagnement --}}
            <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="border-b border-border pb-3 text-sm font-bold text-text">
                    Synthèse de l'accompagnement
                </h3>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Actions de coaching</span>
                    <strong class="text-sm text-text">{{ $coachingActions->count() }}</strong>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Suivis enregistrés</span>
                    <strong class="text-sm text-text">{{ $followUps->count() }}</strong>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Rapports disponibles</span>
                    <strong class="text-sm text-text">{{ $reports->count() }}</strong>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">Comptes rendus détaillés</span>
                    <strong class="text-sm text-text">{{ $detailedFollowUps->count() }}</strong>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection