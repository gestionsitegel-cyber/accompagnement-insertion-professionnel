@extends('layouts.coach')

@section('title', 'Dossier - ' . $beneficiary->last_name . ' ' . $beneficiary->first_name)

@section('content')
<div class="space-y-6">

    {{-- Navigation --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a
            href="{{ route('coach.beneficiaries.index') }}"
            class="inline-flex items-center gap-2 text-xs font-semibold text-muted transition hover:text-primary-dark"
        >
            &larr; Retour à mes bénéficiaires
        </a>

        <span class="rounded-lg border border-border bg-white px-3 py-2 font-mono text-[11px] text-muted">
            Ref : {{ $beneficiary->reference ?? 'Aucun' }}
        </span>
    </div>

    {{-- Informations personnelles et entreprise --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- Identité --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div>
                <h3 class="text-sm font-bold text-text">Identité du Bénéficiaire</h3>
                <p class="mt-1 text-[11px] text-muted">Informations personnelles et coordonnées.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                <div>
                    <span class="mb-1 block text-[11px] text-muted">Nom & Prénoms</span>
                    <strong class="font-semibold text-text">{{ $beneficiary->last_name }} {{ $beneficiary->first_name }}</strong>
                </div>

                <div>
                    <span class="mb-1 block text-[11px] text-muted">Téléphone</span>
                    <strong class="font-semibold text-text">{{ $beneficiary->phone }}</strong>
                </div>

                <div>
                    <span class="mb-1 block text-[11px] text-muted">Email</span>
                    <strong class="font-semibold text-text">{{ $beneficiary->email ?? 'Aucun' }}</strong>
                </div>

                <div>
                    <span class="mb-1 block text-[11px] text-muted">Ville / Commune</span>
                    <strong class="font-semibold text-text">{{ $beneficiary->city ?? 'Aucun' }}</strong>
                </div>
            </div>
        </div>

        {{-- Entreprise --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div>
                <h3 class="text-sm font-bold text-text">Entreprise / Projet Associé</h3>
                <p class="mt-1 text-[11px] text-muted">Informations générales sur l'entreprise du bénéficiaire.</p>
            </div>

            @if($beneficiary->entreprise)
                <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Nom de l'entreprise</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->name }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Forme juridique & Année</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->legal_form ?? 'Aucun' }} ({{ $beneficiary->entreprise->creation_year ?? 'Aucun' }})</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Secteur / Activité principale</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->main_sector ?? 'Aucun' }} - {{ $beneficiary->entreprise->main_activity ?? 'Aucun' }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">RCCM / IFU</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->rccm ?? 'Aucun' }} / {{ $beneficiary->entreprise->ifu ?? 'Aucun' }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Responsable & Contact</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->responsible_name ?? 'Aucun' }} ({{ $beneficiary->entreprise->phone ?? 'Aucun' }})</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Localisation</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->commune ?? 'Aucun' }} - {{ $beneficiary->entreprise->department ?? 'Aucun' }}</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Employés / Femmes / Jeunes</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->employee_count ?? 0 }} ({{ $beneficiary->entreprise->women_count ?? 0 }}F / {{ $beneficiary->entreprise->young_count ?? 0 }}J)</strong>
                    </div>

                    <div>
                        <span class="mb-1 block text-[11px] text-muted">Chiffre d'affaires annuel</span>
                        <strong class="font-semibold text-text">{{ $beneficiary->entreprise->annual_revenue ? number_format($beneficiary->entreprise->annual_revenue, 0, ',', ' ') . ' FCFA' : 'Aucun' }}</strong>
                    </div>
                </div>
            @else
                <p class="rounded-xl border border-dashed border-border bg-background p-4 text-xs text-muted">
                    Aucune entreprise rattachée pour le moment.
                </p>
            @endif
        </div>
    </div>

    {{-- Documents et diagnostics --}}
    <div class="space-y-6">

        {{-- Documents --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-text">Documents & Pièces Justificatives</h3>
                    <p class="mt-1 text-[11px] text-muted">
                        Liste des fichiers et justificatifs téléversés par le bénéficiaire ou l'équipe.
                    </p>
                </div>

                <span class="rounded-full bg-primary-light px-3 py-1 text-[11px] font-semibold text-primary-dark">
                    {{ $beneficiary->documents->count() }} document(s)
                </span>
            </div>

            <div class="space-y-2">
                @forelse($beneficiary->documents as $document)
                    <div class="flex flex-col justify-between gap-3 rounded-xl border border-border bg-background p-4 transition hover:border-primary/40 sm:flex-row sm:items-center">
                        <div class="min-w-0 space-y-1">
                            <span class="inline-block rounded-md bg-primary-light px-2 py-1 text-[10px] font-bold uppercase text-primary-dark">
                                {{ ucfirst(str_replace('_', ' ', $document->document_type)) }}
                            </span>

                            <h5 class="break-words text-xs font-bold text-text">
                                {{ $document->original_name }}
                            </h5>

                            @if($document->description)
                                <p class="text-[11px] italic text-muted">{{ $document->description }}</p>
                            @endif

                            <span class="block text-[10px] text-muted">
                                Ajouté le {{ $document->created_at?->format('d/m/Y à H:i') }}
                                @if($document->relationLoaded('uploader') && $document->uploader)
                                    par {{ $document->uploader->name }}
                                @endif
                            </span>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">

                            {{-- Voir le document --}}
                            <a
                                href="{{ route('coach.beneficiaries.documents.view', [
                                    'beneficiary' => $beneficiary->id,
                                    'document' => $document->id,
                                ]) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-border bg-white px-3 py-2 text-[11px] font-semibold text-primary transition hover:bg-primary/5"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                </svg>
                                Voir
                            </a>

                            {{-- Télécharger le document --}}
                            <a
                                href="{{ route('coach.beneficiaries.documents.download', [
                                    'beneficiary' => $beneficiary->id,
                                    'document' => $document->id,
                                ]) }}"
                                class="inline-flex items-center gap-2 rounded-lg bg-primary px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-primary-dark"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Télécharger
                            </a>

                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-border bg-background p-5 text-center">
                        <p class="text-xs italic text-muted">Aucun document téléversé pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Diagnostics, réponses et résultats --}}
        <div class="space-y-5 rounded-2xl border border-border bg-white p-5 shadow-sm">

            @php
                $journeyLabels = [
                    'professional_diagnostic' => 'Diagnostic professionnel',
                    'primo_entrepreneur' => 'Diagnostic Primo-Entrepreneur',
                    'business_360' => 'Diagnostic Entrepreneur 360°',
                ];

                $statusLabels = [
                    'completed' => 'Terminé',
                    'in_progress' => 'En cours',
                    'active' => 'Actif',
                    'pending' => 'En attente',
                    'draft' => 'Brouillon',
                    'archived' => 'Archivé',
                    'cancelled' => 'Annulé',
                    'failed' => 'Échoué',
                ];

                $stepStatusLabels = [
                    'completed' => 'Terminée',
                    'in_progress' => 'En cours',
                    'active' => 'En cours',
                    'pending' => 'En attente',
                    'skipped' => 'Ignorée',
                    'cancelled' => 'Annulée',
                ];

                $targetJourneyLabels = [
                    'professional_diagnostic' => 'Diagnostic professionnel',
                    'primo_entrepreneur' => 'Primo-Entrepreneur',
                    'business_360' => 'Diagnostic Entrepreneur 360°',
                ];
            @endphp

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-text">
                        Diagnostics, réponses et résultats détaillés
                    </h3>

                    <p class="mt-1 text-[11px] text-muted">
                        Consultation complète des questionnaires, des réponses et des évaluations du bénéficiaire.
                    </p>
                </div>

                <span class="rounded-full bg-primary-light px-3 py-1.5 text-[11px] font-semibold text-primary-dark">
                    {{ $beneficiary->journeys->count() }} parcours
                </span>
            </div>

            <div class="space-y-5">

                @forelse($beneficiary->journeys as $journey)

                    <section class="space-y-5 rounded-2xl border border-primary/20 bg-primary-light/20 p-4 sm:p-5">

                        {{-- EN-TÊTE DU PARCOURS --}}

                        <div class="flex flex-col justify-between gap-3 border-b border-primary/20 pb-4 lg:flex-row lg:items-center">

                            <div class="min-w-0">

                                <span class="inline-flex rounded-full bg-primary-light px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-primary-dark">
                                    {{ $journeyLabels[$journey->journey_type] ?? str_replace('_', ' ', $journey->journey_type) }}
                                </span>

                                <h4 class="mt-2 text-base font-bold text-text">
                                    {{ $journey->title
                                        ?? $journey->questionnaireVersion?->questionnaire?->name
                                        ?? 'Parcours de diagnostic' }}
                                </h4>

                                <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-[11px] text-muted">
                                    <span>
                                        Référence du parcours :
                                        <strong class="text-text">#{{ $journey->id }}</strong>
                                    </span>

                                    <span>
                                        Statut :
                                        <strong class="text-text">
                                            {{ $statusLabels[$journey->status] ?? ucfirst(str_replace('_', ' ', $journey->status)) }}
                                        </strong>
                                    </span>

                                    @if($journey->completed_at)
                                        <span>
                                            Finalisé le :
                                            <strong class="text-text">
                                                {{ $journey->completed_at->format('d/m/Y à H:i') }}
                                            </strong>
                                        </span>
                                    @endif

                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">

                                @if($journey->administrativeDossier)
                                    <span class="rounded-lg border border-border bg-white px-3 py-1.5 text-[10px] font-semibold text-primary-dark">
                                        Dossier :
                                        {{ $statusLabels[$journey->administrativeDossier->status]
                                            ?? ucfirst(str_replace('_', ' ', $journey->administrativeDossier->status)) }}
                                    </span>
                                @endif

                                <span class="rounded-lg border border-border bg-white px-3 py-1.5 text-[10px] font-semibold text-muted">
                                    Mis à jour :
                                    {{ $journey->updated_at?->format('d/m/Y à H:i') ?? 'Non renseigné' }}
                                </span>

                            </div>

                        </div>

                        {{-- ÉTAPES DU PARCOURS --}}

                        @if($journey->steps->isNotEmpty())

                            <div class="space-y-3">

                                <h5 class="text-xs font-bold uppercase tracking-wider text-text">
                                    Étapes du parcours
                                </h5>

                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3">

                                    @foreach($journey->steps as $step)

                                        <div class="flex items-center justify-between gap-3 rounded-xl border border-border bg-white p-3">

                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-text">
                                                    {{ $step->title ?? $step->code }}
                                                </p>

                                                @if($step->title)
                                                    <p class="mt-0.5 text-[10px] text-muted">
                                                        {{ $step->code }}
                                                    </p>
                                                @endif
                                            </div>

                                            <span class="shrink-0 rounded-md bg-background px-2 py-1 text-[10px] font-semibold text-text">
                                                {{ $stepStatusLabels[$step->status]
                                                    ?? ucfirst(str_replace('_', ' ', $step->status)) }}
                                            </span>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        @endif

                        {{-- DIAGNOSTICS ET SESSIONS --}}

                        @forelse($journey->coachDiagnostics as $diagnostic)

                            @php
                                $session = $diagnostic['session'];
                                $version = $diagnostic['version'];
                                $result = $diagnostic['result'];
                                $answers = $diagnostic['answers'];
                                $sections = $diagnostic['sections'];
                                $scores = $diagnostic['scores'];
                                $globalScore = $diagnostic['global_score'];
                                $sectionScores = $diagnostic['section_scores'];
                            @endphp

                            <div class="space-y-5 rounded-xl border border-border bg-white p-4 sm:p-5">

                                {{-- INFORMATIONS DE LA SESSION --}}

                                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border pb-3">

                                    <div>
                                        <h5 class="text-sm font-bold text-text">
                                            {{ $version?->questionnaire?->name ?? 'Questionnaire de diagnostic' }}
                                        </h5>

                                        <p class="mt-1 text-[11px] text-muted">
                                            Version :
                                            {{ $version?->version ?? 'Non renseignée' }}
                                            · Session :
                                            #{{ $session->id }}
                                        </p>

                                        <p class="mt-1 text-[11px] text-muted">
                                            Session créée le :
                                            {{ $session->created_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                                            ·
                                            Dernière mise à jour :
                                            {{ $session->updated_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                                        </p>
                                    </div>

                                    <span class="rounded-lg bg-green-50 px-3 py-1.5 text-[10px] font-bold text-green-700">
                                        Session terminée
                                    </span>

                                </div>

                                {{-- RÉSULTATS GLOBAUX --}}

                                @if($result)

                                    <div class="space-y-4 rounded-xl border border-primary/20 bg-primary-light/20 p-4">

                                        <div class="flex flex-wrap items-center justify-between gap-3">

                                            <h5 class="text-xs font-bold uppercase tracking-wider text-text">
                                                Résultat de l'évaluation
                                            </h5>

                                            <span class="rounded-lg bg-white px-3 py-1.5 text-[10px] font-semibold text-primary-dark">
                                                {{ $result->result_code ?? 'Résultat enregistré' }}
                                            </span>

                                        </div>

                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                                            <div class="rounded-lg border border-border bg-white p-3">

                                                <p class="text-[10px] font-medium text-muted">
                                                    Score global
                                                </p>

                                                <p class="mt-1 text-xl font-extrabold text-primary-dark">
                                                    {{ $result->score !== null
                                                        ? number_format((float) $result->score, 2, ',', ' ')
                                                        : 'Non renseigné' }}
                                                </p>

                                            </div>

                                            @if(data_get($result->details, 'percentage') !== null)

                                                <div class="rounded-lg border border-border bg-white p-3">

                                                    <p class="text-[10px] font-medium text-muted">
                                                        Pourcentage obtenu
                                                    </p>

                                                    <p class="mt-1 text-xl font-extrabold text-primary-dark">
                                                        {{ number_format((float) data_get($result->details, 'percentage'), 2, ',', ' ') }} %
                                                    </p>

                                                </div>

                                            @endif

                                            <div class="rounded-lg border border-border bg-white p-3">

                                                <p class="text-[10px] font-medium text-muted">
                                                    Appréciation
                                                </p>

                                                <p class="mt-1 text-sm font-bold text-text">
                                                    {{ $result->result_label
                                                        ?? $result->resultRule?->result_label
                                                        ?? 'Non renseignée' }}
                                                </p>

                                            </div>

                                            <div class="rounded-lg border border-border bg-white p-3">

                                                <p class="text-[10px] font-medium text-muted">
                                                    Date de génération
                                                </p>

                                                <p class="mt-1 text-xs font-semibold text-text">
                                                    {{ $result->generated_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                                                </p>

                                            </div>

                                            @if(data_get($result->details, 'question_count') !== null)

                                                <div class="rounded-lg border border-border bg-white p-3">

                                                    <p class="text-[10px] font-medium text-muted">
                                                        Questions évaluées
                                                    </p>

                                                    <p class="mt-1 text-sm font-bold text-text">
                                                        {{ data_get($result->details, 'question_count') }}
                                                    </p>

                                                </div>

                                            @endif

                                            @if($result->target_journey_type)

                                                <div class="rounded-lg border border-border bg-white p-3">

                                                    <p class="text-[10px] font-medium text-muted">
                                                        Orientation proposée
                                                    </p>

                                                    <p class="mt-1 text-xs font-bold text-primary-dark">
                                                        {{ $targetJourneyLabels[$result->target_journey_type]
                                                            ?? ucfirst(str_replace('_', ' ', $result->target_journey_type)) }}
                                                    </p>

                                                </div>

                                            @endif

                                        </div>

                                        @if($result->recommendation)

                                            <div class="rounded-lg border border-border bg-white p-3">

                                                <p class="mb-1 text-[10px] font-bold uppercase tracking-wider text-primary-dark">
                                                    Recommandations
                                                </p>

                                                <p class="whitespace-pre-line text-xs leading-6 text-text">
                                                    {{ $result->recommendation }}
                                                </p>

                                            </div>

                                        @endif

                                        @if($result->resultRule?->description)

                                            <div class="rounded-lg bg-white p-3">

                                                <p class="mb-1 text-[10px] font-bold text-text">
                                                    Description du résultat
                                                </p>

                                                <p class="whitespace-pre-line text-xs leading-5 text-muted">
                                                    {{ $result->resultRule->description }}
                                                </p>

                                            </div>

                                        @endif

                                    </div>

                                @else

                                    <div class="rounded-lg border border-dashed border-border bg-background p-4">

                                        <p class="text-xs italic text-muted">
                                            Aucun résultat final associé à cette session.
                                        </p>

                                    </div>

                                @endif

                                {{-- SCORES PAR SECTION : ENTREPRENEUR 360° --}}

                                @if($journey->journey_type === 'business_360' && $globalScore)

                                    <div class="space-y-3">

                                        <h5 class="text-xs font-bold uppercase tracking-wider text-text">
                                            Analyse globale et scores par domaine
                                        </h5>

                                        <div class="rounded-xl border border-primary/20 bg-primary-light/20 p-4">

                                            <div class="flex flex-wrap items-center justify-between gap-3">

                                                <div>
                                                    <p class="text-xs font-bold text-text">
                                                        Score global de l'entreprise
                                                    </p>

                                                    <p class="mt-1 text-[10px] text-muted">
                                                        Évaluation de l'ensemble des domaines diagnostiqués.
                                                    </p>
                                                </div>

                                                <p class="text-2xl font-extrabold text-primary-dark">
                                                    {{ $globalScore->percentage !== null
                                                        ? number_format((float) $globalScore->percentage, 2, ',', ' ') . ' %'
                                                        : 'Non calculé' }}
                                                </p>

                                            </div>

                                            <p class="mt-2 text-[11px] text-muted">
                                                Score obtenu :
                                                <strong class="text-text">
                                                    {{ number_format((float) $globalScore->score, 2, ',', ' ') }}
                                                    /
                                                    {{ number_format((float) $globalScore->max_score, 2, ',', ' ') }}
                                                </strong>
                                            </p>

                                        </div>

                                        @if($sectionScores->isNotEmpty())

                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                                @foreach($sectionScores as $score)

                                                    <div class="rounded-xl border border-border bg-background p-4">

                                                        <div class="mb-3 flex items-start justify-between gap-2">

                                                            <h6 class="text-xs font-bold leading-5 text-text">
                                                                {{ $score->section?->title ?? $score->score_key }}
                                                            </h6>

                                                            <span class="shrink-0 rounded-lg bg-primary-light px-2 py-1 text-[10px] font-extrabold text-primary-dark">
                                                                {{ $score->percentage !== null
                                                                    ? number_format((float) $score->percentage, 2, ',', ' ') . ' %'
                                                                    : 'Non calculé' }}
                                                            </span>

                                                        </div>

                                                        <div class="h-2 w-full overflow-hidden rounded-full bg-white">

                                                            <div
                                                                class="h-full rounded-full bg-primary transition-all"
                                                                style="width: {{ max(0, min(100, (float) $score->percentage)) }}%"
                                                            ></div>

                                                        </div>

                                                        <p class="mt-2 text-[10px] text-muted">
                                                            Score obtenu :
                                                            <strong class="text-text">
                                                                {{ number_format((float) $score->score, 2, ',', ' ') }}
                                                                /
                                                                {{ number_format((float) $score->max_score, 2, ',', ' ') }}
                                                            </strong>
                                                        </p>

                                                    </div>

                                                @endforeach

                                            </div>

                                        @else

                                            <p class="text-xs italic text-muted">
                                                Aucun score détaillé par section n'est disponible.
                                            </p>

                                        @endif

                                    </div>

                                @endif

                                {{-- QUESTIONS ET RÉPONSES --}}

                                <div class="space-y-4 border-t border-border pt-4">

                                    <div>
                                        <h5 class="text-xs font-bold uppercase tracking-wider text-text">
                                            Questions et réponses du bénéficiaire
                                        </h5>

                                        <p class="mt-1 text-[11px] text-muted">
                                            Consultation des questions réellement enregistrées dans cette version du questionnaire.
                                        </p>
                                    </div>

                                    @forelse($sections as $section)

                                        <div class="overflow-hidden rounded-xl border border-border bg-white">

                                            <div class="border-b border-border bg-background px-4 py-3">

                                                <div class="flex flex-wrap items-center justify-between gap-2">

                                                    <div>
                                                        <p class="text-[10px] font-bold uppercase tracking-wider text-primary-dark">
                                                            {{ $section->code }}
                                                        </p>

                                                        <h6 class="mt-1 text-xs font-bold text-text">
                                                            {{ $section->title }}
                                                        </h6>
                                                    </div>

                                                    <span class="rounded-md bg-white px-2 py-1 text-[10px] font-semibold text-muted">
                                                        {{ $section->questions->count() }} question(s)
                                                    </span>

                                                </div>

                                                @if($section->description)
                                                    <p class="mt-2 text-[11px] leading-5 text-muted">
                                                        {{ $section->description }}
                                                    </p>
                                                @endif

                                            </div>

                                            <div class="divide-y divide-border px-4">

                                                @foreach($section->questions as $question)

                                                    @php
                                                        $answer = $answers->get($question->id);

                                                        $json = $answer?->value_json;

                                                        $selectedIds = data_get($json, 'option_ids', []);
                                                        $selectedCodes = data_get($json, 'option_codes', []);

                                                        $selectedIds = is_array($selectedIds) ? $selectedIds : [];
                                                        $selectedCodes = is_array($selectedCodes) ? $selectedCodes : [];

                                                        $isMultiple = $question->question_type === 'multiple_choice';

                                                        $selectedOptions = $question->options->filter(
                                                            fn ($option) =>
                                                                in_array($option->id, $selectedIds)
                                                                || in_array($option->code, $selectedCodes)
                                                        );

                                                        $otherText = data_get($json, 'other_text');

                                                        $hasAnswer = $answer && (
                                                            filled($answer->value)
                                                            || $answer->option
                                                            || !empty($selectedIds)
                                                            || !empty($selectedCodes)
                                                            || filled($otherText)
                                                            || filled($json)
                                                        );
                                                    @endphp

                                                    <div class="space-y-2 py-4">

                                                        <div>
                                                            <p class="text-[10px] font-mono font-semibold text-primary-dark">
                                                                {{ $question->code }}
                                                            </p>

                                                            <p class="mt-1 text-xs font-semibold leading-5 text-text">
                                                                {{ $question->label }}
                                                            </p>
                                                        </div>

                                                        <div class="pl-2">

                                                            @if(!$hasAnswer)

                                                                <p class="rounded-lg bg-background px-3 py-2 text-[11px] italic text-muted">
                                                                    Aucune réponse renseignée.
                                                                </p>

                                                            @elseif($isMultiple)

                                                                <div class="flex flex-wrap gap-2">

                                                                    @forelse($selectedOptions as $option)

                                                                        <span class="inline-flex items-center gap-1 rounded-lg bg-primary-light px-3 py-2 text-[11px] font-semibold text-primary-dark">
                                                                            <span>✓</span>
                                                                            {{ $option->label }}
                                                                        </span>

                                                                    @empty

                                                                        @if(empty($selectedIds) && empty($selectedCodes))
                                                                            <span class="text-xs text-text">
                                                                                {{ $answer->value ?? 'Réponse enregistrée' }}
                                                                            </span>
                                                                        @endif

                                                                    @endforelse

                                                                    @if($otherText)
                                                                        <span class="rounded-lg bg-background px-3 py-2 text-[11px] text-text">
                                                                            Autre : {{ $otherText }}
                                                                        </span>
                                                                    @endif

                                                                </div>

                                                            @elseif($answer->option)

                                                                <div class="inline-flex flex-wrap items-center gap-2 rounded-lg bg-primary-light px-3 py-2">

                                                                    <span class="text-xs font-semibold text-primary-dark">
                                                                        {{ $answer->option->label }}
                                                                    </span>

                                                                    @if($answer->option->numeric_value !== null)

                                                                        <span class="text-[10px] text-muted">
                                                                            Valeur :
                                                                            {{ $answer->option->numeric_value }}
                                                                        </span>

                                                                    @endif

                                                                </div>

                                                            @elseif(filled($answer->value))

                                                                <p class="whitespace-pre-line rounded-lg bg-background px-3 py-2 text-xs leading-6 text-text">
                                                                    {{ $answer->value }}
                                                                </p>

                                                            @elseif(is_array($json))

                                                                <div class="space-y-1 rounded-lg bg-background p-3">

                                                                    @foreach($json as $key => $jsonValue)

                                                                        @if(!in_array($key, ['option_ids', 'option_codes', 'other_text']))

                                                                            <p class="text-xs text-text">
                                                                                <strong>{{ ucfirst(str_replace('_', ' ', $key)) }} :</strong>

                                                                                {{ is_array($jsonValue)
                                                                                    ? implode(', ', $jsonValue)
                                                                                    : (is_scalar($jsonValue) ? $jsonValue : json_encode($jsonValue, JSON_UNESCAPED_UNICODE)) }}
                                                                            </p>

                                                                        @endif

                                                                    @endforeach

                                                                </div>

                                                            @else

                                                                <p class="text-xs text-text">
                                                                    Réponse enregistrée.
                                                                </p>

                                                            @endif

                                                        </div>

                                                    </div>

                                                @endforeach

                                            </div>

                                        </div>

                                    @empty

                                        <div class="rounded-xl border border-dashed border-border bg-background p-5 text-center">

                                            <p class="text-xs italic text-muted">
                                                Aucune section disponible pour cette version du questionnaire.
                                            </p>

                                        </div>

                                    @endforelse

                                </div>

                                {{-- DOCUMENTS PROPRES AU DIAGNOSTIC --}}

                                @if($diagnostic['documents']->isNotEmpty())

                                    <div class="space-y-2 border-t border-border pt-4">

                                        <h5 class="text-xs font-bold text-text">
                                            Documents associés à ce diagnostic
                                        </h5>

                                        @foreach($diagnostic['documents'] as $document)

                                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-background p-3">

                                                <div>
                                                    <p class="text-xs font-semibold text-text">
                                                        {{ $document->original_name }}
                                                    </p>

                                                    <p class="mt-1 text-[10px] text-muted">
                                                        Transmis le :
                                                        {{ $document->created_at?->format('d/m/Y à H:i') }}
                                                    </p>
                                                </div>

                                                <a
                                                    href="{{ Storage::url($document->file_path) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="rounded-lg bg-primary px-3 py-2 text-[10px] font-semibold text-white transition hover:bg-primary-dark"
                                                >
                                                    Consulter le document
                                                </a>

                                            </div>

                                        @endforeach

                                    </div>

                                @endif

                            </div>

                        @empty

                            <div class="rounded-xl border border-dashed border-border bg-background p-6 text-center">

                                <p class="text-xs font-semibold text-text">
                                    Aucun diagnostic finalisé n'est disponible pour ce parcours.
                                </p>

                                <p class="mt-1 text-[11px] text-muted">
                                    Les informations apparaîtront ici lorsqu'une session de diagnostic aura été finalisée.
                                </p>

                            </div>

                        @endforelse

                    </section>

                @empty

                    <div class="rounded-xl border border-dashed border-border bg-background p-8 text-center">

                        <p class="text-xs italic text-muted">
                            Aucun diagnostic ou parcours trouvé pour ce bénéficiaire.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>




{{-- ADMINISTRATION DES DIAGNOSTICS --}}
<div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

    <div>
        <h3 class="text-sm font-bold text-text">
            Administrer une évaluation diagnostique
        </h3>
        <p class="mt-1 text-[11px] text-muted">
            Le coach peut administrer individuellement les anciens diagnostics
            au bénéficiaire et consulter les résultats de chaque évaluation.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        {{-- Diagnostic professionnel --}}
        <div class="flex flex-col justify-between gap-4 rounded-xl border border-primary/20 bg-primary-light/20 p-4">

            <div>
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-white text-primary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M5 12v5c4.5 3 9.5 3 14 0v-5"/>
                    </svg>
                </div>

                <h4 class="text-sm font-bold text-text">
                    Diagnostic professionnel
                </h4>

                <p class="mt-2 text-[11px] leading-5 text-muted">
                    Évaluer le profil, les compétences, l'expérience et la situation professionnelle du bénéficiaire.
                </p>
            </div>

            <a
                href="{{ route('coach.diagnostics.professional.show', ['beneficiary' => $beneficiary->id]) }}"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-dark"
            >
                Administrer le diagnostic
            </a>
        </div>

        {{-- Diagnostic Primo-entrepreneur --}}
        <div class="flex flex-col justify-between gap-4 rounded-xl border border-primary/20 bg-primary-light/20 p-4">

            <div>
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-white text-primary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 8v8m-4-4h8"/>
                        <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                    </svg>
                </div>

                <h4 class="text-sm font-bold text-text">
                    Diagnostic Primo-entrepreneur
                </h4>

                <p class="mt-2 text-[11px] leading-5 text-muted">
                    Évaluer la préparation, la motivation et la maturité du porteur de projet.
                </p>
            </div>

            <a
                href="{{ route('coach.diagnostics.primo.show', ['beneficiary' => $beneficiary->id]) }}"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-dark"
            >
                Administrer le diagnostic
            </a>
        </div>

        {{-- Diagnostic Entrepreneur 360 --}}
        <div class="flex flex-col justify-between gap-4 rounded-xl border border-primary/20 bg-primary-light/20 p-4">

            <div>
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-white text-primary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                    </svg>
                </div>

                <h4 class="text-sm font-bold text-text">
                    Diagnostic Entrepreneur 360°
                </h4>

                <p class="mt-2 text-[11px] leading-5 text-muted">
                    Analyser les différents domaines de fonctionnement et de performance de l'entreprise.
                </p>
            </div>

            <a
                href="{{ route('coach.diagnostics.business360.show', ['beneficiary' => $beneficiary->id]) }}"
                class="inline-flex items-center justify-center rounded-lg bg-primary px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-dark"
            >
                Administrer le diagnostic
            </a>
        </div>

    </div>
</div>




    {{-- Historique des suivis et actions --}}
    <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- Historique des suivis --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <h3 class="text-sm font-bold text-text">Comptes Rendus de Suivi Enregistrés</h3>

            <div class="space-y-3">
                @forelse($beneficiary->followUps as $followUp)
                    <div class="flex flex-col justify-between gap-3 rounded-xl border border-border bg-background p-3 text-xs sm:flex-row sm:items-start">
                        <div class="min-w-0">
                            <span class="text-[10px] text-muted">
                                {{ $followUp->follow_up_date?->format('d/m/Y') }}
                            </span>

                            <h5 class="mt-1 font-bold text-text">{{ $followUp->subject }}</h5>

                            <p class="mt-1 line-clamp-2 text-muted">
                                {{ $followUp->observation }}
                            </p>
                        </div>

                        <div class="flex shrink-0 gap-3">
                            <a href="{{ route('coach.followups.show', $followUp) }}" class="font-semibold text-primary-dark hover:underline">Voir</a>
                            <a href="{{ route('coach.followups.edit', $followUp) }}" class="font-semibold text-primary-dark hover:underline">Modifier</a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs italic text-muted">Aucun suivi enregistré pour ce bénéficiaire.</p>
                @endforelse
            </div>
        </div>

        {{-- Historique des actions et rapports --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <h3 class="text-sm font-bold text-text">Actions & Rapports Générés</h3>

            <div class="space-y-3">
                @forelse($beneficiary->coachingActions as $action)
                    <div class="flex flex-col justify-between gap-3 rounded-xl border border-border bg-background p-3 text-xs sm:flex-row sm:items-start">
                        <div>
                            <span class="mb-1 inline-block rounded-md bg-primary-light px-2 py-1 text-[10px] font-semibold text-primary-dark">
                                {{ $action->action_type }}
                            </span>

                            <h5 class="font-bold text-text">{{ $action->title }}</h5>

                            <span class="mt-1 block text-[10px] text-muted">
                                Prévu le : {{ $action->action_date?->format('d/m/Y') }}
                            </span>
                        </div>

                        <a href="{{ route('coach.actions.edit', $action) }}" class="shrink-0 font-semibold text-primary-dark hover:underline">
                            Modifier
                        </a>
                    </div>
                @empty
                    <p class="text-xs italic text-muted">Aucune action enregistrée.</p>
                @endforelse

                @isset($beneficiary->reports)
                    @foreach($beneficiary->reports as $report)
                        <div class="flex flex-col justify-between gap-3 rounded-xl border border-border bg-background p-3 text-xs sm:flex-row sm:items-start">
                            <div>
                                <span class="mb-1 inline-block rounded-md bg-primary-light px-2 py-1 text-[10px] font-semibold text-primary-dark">
                                    Rapport : {{ $report->report_type }}
                                </span>

                                <h5 class="font-bold text-text">{{ $report->title }}</h5>
                            </div>

                            <div class="flex shrink-0 gap-3">
                                <a href="{{ route('coach.reports.show', $report) }}" class="font-semibold text-primary-dark hover:underline">Consulter</a>
                                <a href="{{ route('coach.reports.edit', $report) }}" class="font-semibold text-primary-dark hover:underline">Modifier</a>
                            </div>
                        </div>
                    @endforeach
                @endisset
            </div>
        </div>
    </div>

    {{-- Formulaires de suivi, actions et rapports --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

        {{-- Nouveau suivi --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div>
                <h4 class="text-sm font-bold text-text">Nouveau Compte Rendu de Suivi</h4>
                <p class="mt-1 text-[11px] text-muted">Enregistrer un entretien avec le bénéficiaire.</p>
            </div>

            <form action="{{ route('coach.followups.store', $beneficiary) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="journey_id" value="{{ $beneficiary->journeys->first()?->id }}">

                <div>
                    <label class="mb-1 block font-semibold text-text">Date de l'entretien *</label>
                    <input type="date" name="follow_up_date" required value="{{ date('Y-m-d') }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Sujet *</label>
                    <input type="text" name="subject" required placeholder="Ex: Point d'étape plan de financement" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
                                
                <div>
                    <label class="mb-1 block font-semibold text-text">
                        Type d'action réalisé *
                    </label>

                    <select
                        name="action_type"
                        required
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                        <option value="">Sélectionner un type d'action</option>
                        <option value="COACHING">Coaching</option>
                        <option value="FORMATION">Formation</option>
                        <option value="ACCOMPAGNEMENT">Accompagnement</option>
                        <option value="ORIENTATION">Orientation</option>
                        <option value="SUIVI">Suivi</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">
                        Objectif *
                    </label>

                    <textarea
                        name="objective"
                        rows="3"
                        required
                        maxlength="5000"
                        placeholder="Précisez l'objectif poursuivi pendant cette intervention..."
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    ></textarea>
                </div>


                <div>
                    <label class="mb-1 block font-semibold text-text">Observation / Progrès</label>
                    <textarea name="observation" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Détails de l'échange..."></textarea>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Difficultés rencontrées</label>
                    <textarea name="difficulties" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Obstacles identifiés..."></textarea>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Prochaines actions</label>
                    <textarea name="next_actions" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Engagements pris..."></textarea>
                </div>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block font-semibold text-text">Statut *</label>
                        <select name="status" required class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="completed">Réalisé</option>
                            <!-- <option value="planned">Planifié</option>
                            <option value="cancelled">Annulé</option> -->
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block font-semibold text-text">Prochaine date</label>
                        <input type="date" name="next_follow_up_date" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                    Enregistrer le suivi
                </button>
            </form>
        </div>

        {{-- Planification d'une action --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div>
                <h4 class="text-sm font-bold text-text">Planifier une Action</h4>
                <p class="mt-1 text-[11px] text-muted">Programmer une intervention ou une formation.</p>
            </div>

            <form action="{{ route('coach.actions.store', $beneficiary) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="journey_id" value="{{ $beneficiary->journeys->first()?->id }}">

                <div>
                    <label class="mb-1 block font-semibold text-text">Type d'Action *</label>
                    <select name="action_type" required class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="COACHING">Coaching</option>
                        <option value="FORMATION">Formation</option>
                        <option value="ACCOMPAGNEMENT">Accompagnement</option>
                        <option value="ORIENTATION">Orientation</option>
                        <option value="SUIVI">Suivi</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Titre *</label>
                    <input type="text" name="title" required placeholder="Ex: Atelier comptabilité" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Description</label>
                    <textarea name="description" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Détails de l'action..."></textarea>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Date de l'action *</label>
                    <input type="date" name="action_date" required value="{{ date('Y-m-d') }}" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Statut *</label>
                    <select name="status" required class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="planned">Planifiée</option>
                        <option value="completed" selected>Réalisée</option>
                        <option value="cancelled">Annulée</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Notes</label>
                    <textarea name="notes" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Remarques additionnelles..."></textarea>
                </div>

                <button type="submit" class="w-full rounded-lg bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                    Ajouter l'action
                </button>
            </form>
        </div>

        {{-- Rédaction d'un rapport --}}
        <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div>
                <h4 class="text-sm font-bold text-text">Rédiger un Rapport</h4>
                <p class="mt-1 text-[11px] text-muted">Produire un bilan de l'accompagnement.</p>
            </div>

            <form action="{{ route('coach.reports.store', $beneficiary) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="journey_id" value="{{ $beneficiary->journeys->first()?->id }}">

                <div>
                    <label class="mb-1 block font-semibold text-text">Type de Rapport *</label>
                    <input type="text" name="report_type" required placeholder="Ex: Bilan de fin de parcours" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Titre *</label>
                    <input type="text" name="title" required placeholder="Titre du rapport" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Contenu / Synthèse</label>
                    <textarea name="content" rows="6" class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary" placeholder="Synthèse complète de l'accompagnement..."></textarea>
                </div>

                <div>
                    <label class="mb-1 block font-semibold text-text">Format *</label>
                    <select name="format" required class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="pdf">PDF</option>
                        <option value="docx">Word (DOCX)</option>
                    </select>
                </div>

                <button type="submit" class="w-full rounded-lg bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                    Générer le rapport
                </button>
            </form>
        </div>
    </div>



</div>
@endsection