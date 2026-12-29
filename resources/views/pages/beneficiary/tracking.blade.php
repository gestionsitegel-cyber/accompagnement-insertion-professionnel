@extends('layouts.public')

@section('title', 'Suivi de mon parcours')

@section('content')

<div class="min-h-[calc(100vh-80px)] bg-background px-4 py-5 sm:px-6 sm:py-7">

    <div class="relative z-10 mx-auto max-w-5xl">

        {{-- En-tête --}}
        <div class="mb-6 text-center sm:mb-8">

            <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary-light px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-primary-dark">
                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                Votre espace personnel
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-text sm:text-3xl lg:text-4xl">
                Suivi de mon parcours
            </h1>

            <p class="mx-auto mt-2 max-w-2xl text-sm leading-6 text-muted sm:text-base">
                Retrouvez votre progression, vos résultats et l'historique de vos diagnostics.
            </p>

        </div>

        {{-- Informations du bénéficiaire --}}
        <div class="mb-7 overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

            <div class="h-1 bg-primary"></div>

            <div class="p-4 sm:p-5">

                <h2 class="mb-4 text-base font-extrabold text-text sm:text-lg">
                    Mon dossier bénéficiaire
                </h2>

                <div class="grid gap-4 sm:grid-cols-2">

                    <div class="rounded-xl bg-background p-3">
                        <p class="text-xs font-medium text-muted">
                            Nom complet
                        </p>

                        <p class="mt-1 text-sm font-bold text-text">
                            {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-background p-3">
                        <p class="text-xs font-medium text-muted">
                            Téléphone
                        </p>

                        <p class="mt-1 text-sm font-bold text-text">
                            {{ $beneficiary->phone }}
                        </p>
                    </div>

                </div>


            </div>

            {{-- Donner son avis sur la plateforme --}}
            <div class="border-t border-border bg-background/60 px-4 py-4 sm:px-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h3 class="text-sm font-bold text-text">
                            Votre avis nous intéresse
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-muted">
                            Partagez votre expérience et contribuez à l'amélioration de notre plateforme.
                        </p>
                    </div>

                    <a
                        href="{{ route('beneficiary.feedback.create') }}"
                        class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-primary bg-white px-5 py-2.5 text-sm font-bold text-primary-dark transition hover:bg-primary-light focus:outline-none focus:ring-4 focus:ring-primary/20 sm:w-auto"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M7 8h10M7 12h6m-9 8 3.5-3H17a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3v11a3 3 0 0 0 0 1z"
                            />
                        </svg>

                        Donner mon avis
                    </a>

                </div>
            </div>
        </div>

        {{-- Parcours actuel --}}

        <section class="mb-9">

            <div class="mb-4">
                <h2 class="text-xl font-extrabold tracking-tight text-text sm:text-2xl">
                    Mon parcours actuel
                </h2>
            </div>

            @if ($currentJourney)

                <div class="overflow-hidden rounded-2xl border border-primary/20 bg-white shadow-sm">

                    <div class="h-1 bg-primary"></div>

                    <div class="bg-primary-light/60 p-4 sm:p-6">

                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                            <div>
                                <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-primary-dark">
                                    Diagnostic concerné
                                </p>

                                <h3 class="text-lg font-extrabold text-text sm:text-xl">
                                    @switch($currentJourney->journey_type)
                                        @case('pending_orientation')
                                            En attente d'orientation
                                            @break

                                        @case('primo_entrepreneur')
                                            Diagnostic Primo-entrepreneur
                                            @break

                                        @case('business_360')
                                            Diagnostic Entrepreneur 360°
                                            @break

                                        @case('professional_diagnostic')
                                            Diagnostic professionnel
                                            @break

                                        @default
                                            Parcours entrepreneurial
                                    @endswitch
                                </h3>
                            </div>

                            <span class="rounded-full border border-primary/10 bg-white px-3 py-1.5 text-xs font-bold text-primary-dark">
                                {{ $currentJourney->status === 'abandoned' ? 'Abandonné' : ($currentJourney->status === 'draft' ? 'Brouillon' : 'En cours') }}
                            </span>

                        </div>

                        <div class="mb-5 rounded-xl border border-primary/10 bg-white p-4">

                            <p class="mb-1 text-xs font-semibold text-muted">
                                Étape actuelle
                            </p>

                            <p class="text-sm font-bold text-text">
                                {{ $currentJourney->currentStep?->code ?? 'Étape non définie' }}
                            </p>

                        </div>

                        <div class="mb-5 rounded-xl border border-primary/10 bg-white p-4">

                            <h4 class="mb-3 text-sm font-extrabold text-text">
                                Progression du parcours
                            </h4>

                            <div class="space-y-2.5">

                                @foreach ($currentJourney->steps as $step)

                                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border bg-background p-3">

                                        <div>
                                            <p class="text-sm font-semibold text-text">
                                                @switch($step->step_type)
                                                    @case('information')
                                                        Informations initiales
                                                        @break

                                                    @case('orientation')
                                                        Orientation
                                                        @break

                                                    @case('diagnostic')
                                                        Diagnostic
                                                        @break

                                                    @default
                                                        {{ $step->code }}
                                                @endswitch
                                            </p>
                                        </div>

                                        <span class="shrink-0 text-xs font-bold
                                            {{ $step->status === 'completed' ? 'text-green-600' : ($step->status === 'active' ? 'text-primary-dark' : 'text-muted') }}">
                                            {{ $step->status === 'completed' ? 'Terminé' : ($step->status === 'active' ? 'En cours' : 'À venir') }}
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                        {{-- Suivi et Accompagnement du parcours actuel --}}
                        <div class="mt-5 border-t border-primary/15 pt-5">

                            <h4 class="mb-3 text-sm font-extrabold text-text">
                                Accompagnement et suivis associés
                            </h4>

                            <div class="grid gap-4 md:grid-cols-2">

                                {{-- Actions de coaching --}}
                                <div class="rounded-xl border border-border bg-white p-4">

                                    <p class="mb-3 text-xs font-extrabold uppercase tracking-wider text-primary-dark">
                                        Actions de coaching / Formations
                                    </p>

                                    <div class="space-y-2">

                                        @forelse ($currentJourney->coachingActions ?? [] as $action)

                                            <div class="rounded-lg border border-border bg-background p-3 text-sm">

                                                <div class="flex flex-wrap items-center justify-between gap-2">

                                                    <span class="font-semibold text-text">
                                                        {{ $action->title }}
                                                    </span>

                                                    <span class="text-xs text-muted">
                                                        {{ $action->action_date?->format('d/m/Y') }}
                                                    </span>

                                                </div>

                                                @if ($action->description)
                                                    <p class="mt-1 text-xs leading-5 text-muted">
                                                        {{ $action->description }}
                                                    </p>
                                                @endif

                                            </div>

                                        @empty

                                            <p class="text-xs italic text-muted">
                                                Aucune action planifiée pour ce parcours.
                                            </p>

                                        @endforelse

                                    </div>

                                </div>

                                {{-- Comptes rendus de suivi --}}
                                <div class="rounded-xl border border-border bg-white p-4">

                                    <p class="mb-3 text-xs font-extrabold uppercase tracking-wider text-primary-dark">
                                        Rapports de rendez-vous
                                    </p>

                                    <div class="space-y-2">

                                        @forelse ($currentJourney->followUps ?? [] as $followUp)

                                            <div class="rounded-lg border border-border bg-background p-3 text-sm">

                                                <div class="flex flex-wrap items-center justify-between gap-2">

                                                    <span class="font-semibold text-text">
                                                        {{ $followUp->subject }}
                                                    </span>

                                                    <span class="text-xs text-muted">
                                                        {{ $followUp->follow_up_date?->format('d/m/Y') }}
                                                    </span>

                                                </div>

                                                @if ($followUp->observation)
                                                    <p class="mt-1 text-xs leading-5 text-muted">
                                                        <strong>Observation :</strong> {{ $followUp->observation }}
                                                    </p>
                                                @endif

                                            </div>

                                        @empty

                                            <p class="text-xs italic text-muted">
                                                Aucun compte rendu de suivi pour le moment.
                                            </p>

                                        @endforelse

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="mt-5">

                            <form
                                action="{{ route('beneficiary.journey.resume', ['journeyId' => $currentJourney->id]) }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20 sm:w-auto"
                                >
                                    Reprendre ce parcours
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            @else

                <div class="rounded-2xl border border-border bg-white p-5 text-center shadow-sm">

                    <p class="text-sm text-muted">
                        Vous n'avez actuellement aucun parcours en cours.
                    </p>

                </div>

            @endif

        </section>

        {{-- Historique --}}
        <section>

            <div class="mb-4">

                <h2 class="text-xl font-extrabold tracking-tight text-text sm:text-2xl">
                    Historique de mes diagnostics
                </h2>

            </div>

            @forelse ($completedJourneys as $completedJourney)

                <div class="mb-5 overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

                    <div class="h-1 bg-primary/70"></div>

                    <div class="p-4 sm:p-5">

                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                            <div>

                                <h3 class="text-base font-extrabold text-text sm:text-lg">

                                    @switch($completedJourney->journey_type)
                                        @case('primo_entrepreneur')
                                            Diagnostic Primo-entrepreneur
                                            @break

                                        @case('business_360')
                                            Diagnostic Entrepreneur 360°
                                            @break

                                        @case('professional_diagnostic')
                                            Diagnostic professionnel
                                            @break

                                        @default
                                            Parcours entrepreneurial
                                    @endswitch

                                </h3>

                                <p class="mt-1 text-xs text-muted">
                                    Terminé le
                                    {{ $completedJourney->completed_at?->format('d/m/Y') ?? 'Date non renseignée' }}
                                </p>

                            </div>

                            <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700">
                                Terminé
                            </span>

                        </div>

                        @if ($completedJourney->journey_type === 'professional_diagnostic')

                            <div class="mb-4 rounded-xl border border-primary/15 bg-primary-light p-4">

                                <p class="text-sm font-bold text-primary-dark">
                                    Profil professionnel enregistré
                                </p>

                                <p class="mt-1 text-sm leading-6 text-slate-700">
                                    Votre diagnostic professionnel a été finalisé et votre dossier a été transmis à l'administration.
                                </p>

                            </div>

                            @php
                                $dossier = $completedJourney->administrativeDossier;

                                $administrativeStatuses = [
                                    'transmitted' => [
                                        'label' => 'Transmis à l’administration',
                                        'class' => 'bg-blue-50 text-blue-700',
                                    ],
                                    'under_review' => [
                                        'label' => 'En cours d’examen',
                                        'class' => 'bg-yellow-50 text-yellow-700',
                                    ],
                                    'additional_information_requested' => [
                                        'label' => 'Informations complémentaires demandées',
                                        'class' => 'bg-orange-50 text-orange-700',
                                    ],
                                    'processed' => [
                                        'label' => 'Dossier traité',
                                        'class' => 'bg-green-50 text-green-700',
                                    ],
                                ];

                                $administrativeStatus = $dossier
                                    ? ($administrativeStatuses[$dossier->status] ?? null)
                                    : null;
                            @endphp

                            <div class="mb-4 rounded-xl border border-border bg-background p-4">

                                <p class="mb-2 text-xs font-semibold text-muted">
                                    État du traitement administratif
                                </p>

                                @if ($administrativeStatus)

                                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $administrativeStatus['class'] }}">
                                        {{ $administrativeStatus['label'] }}
                                    </span>

                                    @if ($dossier->transmitted_at)
                                        <p class="mt-3 text-xs text-muted">
                                            Transmis le {{ $dossier->transmitted_at->format('d/m/Y à H:i') }}
                                        </p>
                                    @endif

                                @else

                                    <p class="text-sm text-muted">
                                        Informations sur le traitement administratif indisponibles.
                                    </p>

                                @endif

                            </div>

                            <p class="text-xs leading-5 text-muted">
                                Votre profil et vos réponses sont conservés dans votre dossier.
                            </p>

                            <a href="{{ route('diagnostic.professional.profile', ['journeyId' => $completedJourney->id]) }}"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto">
                                Consulter mon profil professionnel
                            </a>

                        @elseif ($completedJourney->journey_type === 'business_360')

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <p class="text-sm text-muted">
                                    {{ $completedJourney->results->count() }}
                                    résultat(s) enregistré(s)
                                </p>

                                @foreach ($completedJourney->results as $result)

                                    <a
                                        href="{{ route('diagnostic.entrepreneur360.results', ['result' => $result->id]) }}"
                                        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto"
                                    >
                                        Consulter mes résultats
                                    </a>

                                @endforeach

                            </div>

                       @else

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <p class="text-sm text-muted">
                                    {{ $completedJourney->results->count() }}
                                    résultat(s) enregistré(s)
                                </p>

                                @foreach ($completedJourney->results as $result)

                                    <a
                                        href="{{ route('diagnostic.primo.results', ['result' => $result->id]) }}"
                                        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto"
                                    >
                                        Consulter mes résultats
                                    </a>

                                @endforeach

                            </div>

                        @endif

                    </div>

                    {{-- Suivi, Rapports et Accompagnements du parcours terminé --}}
                    <div class="border-t border-border bg-background/70 p-4 sm:p-5">

                        <h4 class="mb-3 text-sm font-extrabold text-text">
                            Historique des actions et rapports du parcours
                        </h4>

                        <div class="space-y-4">

                            {{-- Actions de coaching --}}
                            @if(isset($completedJourney->coachingActions) && $completedJourney->coachingActions->isNotEmpty())

                                <div>

                                    <p class="mb-2 text-xs font-bold text-muted">
                                        Actions d'accompagnement réalisées :
                                    </p>

                                    @foreach ($completedJourney->coachingActions as $action)

                                        <div class="mb-2 rounded-xl border border-border bg-white p-3 text-sm">

                                            <div class="flex flex-wrap items-center justify-between gap-2">

                                                <span class="font-semibold text-text">
                                                    {{ $action->title }}
                                                </span>

                                                <span class="text-xs text-muted">
                                                    {{ $action->action_date?->format('d/m/Y') }}
                                                </span>

                                            </div>

                                            @if($action->description)
                                                <p class="mt-1 text-xs leading-5 text-muted">
                                                    {{ $action->description }}
                                                </p>
                                            @endif

                                        </div>

                                    @endforeach

                                </div>

                            @endif

                            {{-- Rapports (Reports) --}}
                            @if(isset($completedJourney->reports) && $completedJourney->reports->isNotEmpty())

                                <div>

                                    <p class="mb-2 text-xs font-bold text-muted">
                                        Rapports générés :
                                    </p>

                                    @foreach ($completedJourney->reports as $report)

                                        <div class="mb-2 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border bg-white p-3 text-sm">

                                            <div>

                                                <span class="font-semibold text-text">
                                                    {{ $report->title ?? 'Rapport d\'évaluation' }}
                                                </span>

                                                <span class="mt-1 block text-xs text-muted">
                                                    Généré le {{ $report->created_at?->format('d/m/Y') }}
                                                </span>

                                            </div>

                                            @if(isset($report->file_path))

                                                <a href="{{ Storage::url($report->file_path) }}" target="_blank" class="text-xs font-bold text-primary-dark transition hover:text-primary">
                                                    Télécharger
                                                </a>

                                            @endif

                                        </div>

                                    @endforeach

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="rounded-2xl border border-border bg-white p-5 text-center shadow-sm">

                    <p class="text-sm text-muted">
                        Vous n'avez pas encore de diagnostic terminé.
                    </p>

                </div>

            @endforelse

        </section>

    </div>

</div>
@endsection
