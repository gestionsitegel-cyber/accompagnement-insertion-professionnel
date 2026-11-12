@extends('layouts.public')

@section('title', 'Suivi de mon parcours')

@section('content')
<div class="relative z-10 mx-auto max-w-5xl px-4 pt-24 pb-12">

    {{-- En-tête --}}
    <div class="mb-10 text-center">
        <p class="mb-2 text-sm font-semibold text-indigo-600">
            Votre espace personnel
        </p>

        <h1 class="text-3xl font-bold text-gray-900">
            Suivi de mon parcours
        </h1>

        <p class="mt-3 text-gray-600">
            Retrouvez votre progression, vos résultats et l'historique de vos diagnostics.
        </p>
    </div>

    {{-- Informations du bénéficiaire --}}
    <div class="mb-10 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-bold text-gray-900">
            Mon dossier bénéficiaire
        </h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Nom complet</p>
                <p class="font-semibold text-gray-900">
                    {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Téléphone</p>
                <p class="font-semibold text-gray-900">
                    {{ $beneficiary->phone }}
                </p>
            </div>
        </div>
    </div>

    {{-- Parcours actuel --}}
    <section class="mb-12">
        <h2 class="mb-5 text-2xl font-bold text-gray-900">
            Mon parcours actuel
        </h2>

        @if ($currentJourney)
            <div class="rounded-2xl border border-indigo-100 bg-indigo-50 p-6">

                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm text-indigo-700">
                            Diagnostic concerné
                        </p>

                        <h3 class="text-xl font-bold text-gray-900">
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

                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-indigo-700">
                        {{ $currentJourney->status === 'abandoned' ? 'Abandonné' : ($currentJourney->status === 'draft' ? 'Brouillon' : 'En cours') }}
                    </span>
                </div>

                <div class="mb-5">
                    <p class="mb-2 text-sm text-gray-600">
                        Étape actuelle
                    </p>

                    <p class="font-semibold text-gray-900">
                        {{ $currentJourney->currentStep?->code ?? 'Étape non définie' }}
                    </p>
                </div>

                <div class="mb-5">
                    <h4 class="mb-3 font-semibold text-gray-900">
                        Progression du parcours
                    </h4>

                    <div class="space-y-3">
                        @foreach ($currentJourney->steps as $step)
                            <div class="flex items-center justify-between gap-3 rounded-lg bg-white p-3">
                                <div>
                                    <p class="font-medium text-gray-800">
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

                                <span class="text-sm font-semibold
                                    {{ $step->status === 'completed' ? 'text-green-600' : ($step->status === 'active' ? 'text-indigo-600' : 'text-gray-500') }}">
                                    {{ $step->status === 'completed' ? 'Terminé' : ($step->status === 'active' ? 'En cours' : 'À venir') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Suivi et Accompagnement du parcours actuel --}}
                <div class="mt-6 border-t border-indigo-100 pt-5">
                    <h4 class="mb-3 font-semibold text-gray-900">
                        Accompagnement et suivis associés
                    </h4>

                    <div class="grid gap-4 md:grid-cols-2">
                        {{-- Actions de coaching --}}
                        <div class="rounded-lg bg-white p-4 border border-indigo-100">
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-indigo-700">
                                Actions de coaching / Formations
                            </p>
                            <div class="space-y-2">
                                @forelse ($currentJourney->coachingActions ?? [] as $action)
                                    <div class="rounded bg-gray-50 p-2.5 text-sm">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium text-gray-900">{{ $action->title }}</span>
                                            <span class="text-xs text-gray-500">{{ $action->action_date?->format('d/m/Y') }}</span>
                                        </div>
                                        @if ($action->description)
                                            <p class="mt-1 text-xs text-gray-600">{{ $action->description }}</p>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500 italic">Aucune action planifiée pour ce parcours.</p>
                                @endforelse
                            </div>
                        </div>

                        {{-- Comptes rendus de suivi --}}
                        <div class="rounded-lg bg-white p-4 border border-indigo-100">
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-indigo-700">
                                Rapports de rendez-vous
                            </p>
                            <div class="space-y-2">
                                @forelse ($currentJourney->followUps ?? [] as $followUp)
                                    <div class="rounded bg-gray-50 p-2.5 text-sm">
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium text-gray-900">{{ $followUp->subject }}</span>
                                            <span class="text-xs text-gray-500">{{ $followUp->follow_up_date?->format('d/m/Y') }}</span>
                                        </div>
                                        @if ($followUp->observation)
                                            <p class="mt-1 text-xs text-gray-600"><strong>Observation :</strong> {{ $followUp->observation }}</p>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-500 italic">Aucun compte rendu de suivi pour le moment.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <form
                        action="{{ route('beneficiary.journey.resume', ['journeyId' => $currentJourney->id]) }}"
                        method="POST"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700"
                        >
                            Reprendre ce parcours
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-center">
                <p class="text-gray-600">
                    Vous n'avez actuellement aucun parcours en cours.
                </p>
            </div>
        @endif
    </section>

    

    {{-- Historique --}}
    <section>
        <h2 class="mb-5 text-2xl font-bold text-gray-900">
            Historique de mes diagnostics
        </h2>


        @forelse ($completedJourneys as $completedJourney)
            <div class="mb-5 rounded-xl border border-gray-200 bg-white p-6">

                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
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

                        <p class="mt-1 text-sm text-gray-500">
                            Terminé le
                            {{ $completedJourney->completed_at?->format('d/m/Y') ?? 'Date non renseignée' }}
                        </p>
                    </div>

                    <span class="rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-700">
                        Terminé
                    </span>
                </div>

                @if ($completedJourney->journey_type === 'professional_diagnostic')

                    <div class="mb-5 rounded-lg border border-indigo-100 bg-indigo-50 p-4">
                        <p class="font-semibold text-indigo-900">
                            Profil professionnel enregistré
                        </p>

                        <p class="mt-1 text-sm text-indigo-800">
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

                    <div class="mb-5 rounded-lg border border-gray-200 p-4">
                        <p class="mb-2 text-sm text-gray-500">
                            État du traitement administratif
                        </p>

                        @if ($administrativeStatus)
                            <span class="inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ $administrativeStatus['class'] }}">
                                {{ $administrativeStatus['label'] }}
                            </span>

                            @if ($dossier->transmitted_at)
                                <p class="mt-3 text-xs text-gray-500">
                                    Transmis le {{ $dossier->transmitted_at->format('d/m/Y à H:i') }}
                                </p>
                            @endif
                        @else
                            <p class="text-sm text-gray-600">
                                Informations sur le traitement administratif indisponibles.
                            </p>
                        @endif
                    </div>

                    <p class="text-sm text-gray-500">
                        Votre profil et vos réponses sont conservés dans votre dossier.
                    </p>

                    <a href="{{ route('diagnostic.professional.profile', ['journeyId' => $completedJourney->id]) }}"
                        class="inline-flex items-center px-4 py-2 mt-4 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        Consulter mon profil professionnel
                    </a>

                @elseif ($completedJourney->journey_type === 'business_360')

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-gray-600">
                            {{ $completedJourney->results->count() }}
                            résultat(s) enregistré(s)
                        </p>

                        @foreach ($completedJourney->results as $result)
                            <a
                                href="{{ route('diagnostic.entrepreneur360.results', ['result' => $result->id]) }}"
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                            >
                                Consulter mes résultats
                            </a>
                        @endforeach
                    </div>

                @else

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-gray-600">
                            {{ $completedJourney->results->count() }}
                            résultat(s) enregistré(s)
                        </p>

                        <span class="text-sm text-gray-500">
                            Résultats conservés dans votre historique
                        </span>
                    </div>

                @endif
            </div>

            {{-- Suivi, Rapports et Accompagnements du parcours terminé --}}
            <div class="mt-6 border-t border-gray-100 pt-5">
                <h4 class="mb-3 text-sm font-bold text-gray-900">
                    Historique des actions et rapports du parcours
                </h4>

                <div class="space-y-3">
                    {{-- Actions de coaching --}}
                    @if(isset($completedJourney->coachingActions) && $completedJourney->coachingActions->isNotEmpty())
                        <div>
                            <p class="mb-1 text-xs font-semibold text-gray-500">Actions d'accompagnement réalisées :</p>
                            @foreach ($completedJourney->coachingActions as $action)
                                <div class="mb-2 rounded-lg bg-gray-50 p-3 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="font-medium text-gray-900">{{ $action->title }}</span>
                                        <span class="text-xs text-gray-500">{{ $action->action_date?->format('d/m/Y') }}</span>
                                    </div>
                                    @if($action->description)
                                        <p class="mt-1 text-xs text-gray-600">{{ $action->description }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Rapports (Reports) --}}
                    @if(isset($completedJourney->reports) && $completedJourney->reports->isNotEmpty())
                        <div>
                            <p class="mb-1 text-xs font-semibold text-gray-500">Rapports générés :</p>
                            @foreach ($completedJourney->reports as $report)
                                <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-900">{{ $report->title ?? 'Rapport d\'évaluation' }}</span>
                                        <span class="block text-xs text-gray-500">Généré le {{ $report->created_at?->format('d/m/Y') }}</span>
                                    </div>
                                    @if(isset($report->file_path))
                                        <a href="{{ Storage::url($report->file_path) }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                            Télécharger
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            
        @empty
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-center">
                <p class="text-gray-600">
                    Vous n'avez pas encore de diagnostic terminé.
                </p>
            </div>
        @endforelse

    </section>

</div>
@endsection
