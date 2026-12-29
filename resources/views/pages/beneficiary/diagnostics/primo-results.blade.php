
@extends('layouts.public')

@section('title', 'Résultats du diagnostic Primo-Entrepreneur')

@section('content')

<div class="relative z-10 mx-auto max-w-5xl px-4 pb-8 pt-20 sm:pt-24">

    {{-- EN-TÊTE --}}
    <div class="mb-6 text-center">

        <p class="mb-1 text-xs font-bold uppercase tracking-wider text-primary-dark">
            Votre parcours entrepreneurial
        </p>

        <h1 class="text-2xl font-extrabold leading-tight text-text sm:text-3xl">
            Résultats de votre diagnostic Primo-Entrepreneur
        </h1>

        <p class="mt-2 text-sm text-muted">
            Voici les résultats de votre évaluation entrepreneuriale.
        </p>

    </div>

    {{-- RÉSULTAT GLOBAL --}}
    <div class="mb-5 rounded-xl border border-primary/20 bg-primary-light p-5 text-center sm:p-6">

        <p class="text-xs font-bold uppercase tracking-wider text-primary-dark">
            Votre score global
        </p>

        <div class="my-2 text-5xl font-extrabold leading-tight text-primary-dark sm:text-6xl">
            {{ number_format((float) $result->score, 2, ',', ' ') }}
            <span class="text-xl font-bold sm:text-2xl">/ 112</span>
        </div>

        @if ($percentage !== null)
            <p class="mb-2 text-sm font-semibold text-primary-dark">
                {{ number_format((float) $percentage, 2, ',', ' ') }} %
            </p>
        @endif

        <h2 class="text-xl font-extrabold text-text sm:text-2xl">
            {{ $result->result_label }}
        </h2>

        @if ($result->recommendation)
            <p class="mx-auto mt-2 max-w-2xl text-sm leading-6 text-text">
                {{ $result->recommendation }}
            </p>
        @endif

    </div>


    {{-- DIAGRAMME DES RÉPONSES --}}
@php
    $answers = $result->questionnaireSession
        ? $result->questionnaireSession
            ->answers()
            ->with('question')
            ->get()
        : collect();

    $chartAnswers = $answers
        ->sortBy(fn ($answer) => $answer->question?->order ?? $answer->question_id)
        ->values()
        ->map(function ($answer, $index) {

            return [
                'label' => 'Question ' . ($index + 1),
                'score' => $answer->numeric_value !== null
                    ? (float) $answer->numeric_value
                    : null,
            ];
        })
        ->filter(fn ($answer) => $answer['score'] !== null)
        ->values();
@endphp

    <div class="mb-5 rounded-xl border border-border bg-white p-4 shadow-sm sm:p-5">

        <div class="mb-4 border-b border-border pb-3">

            <h2 class="text-base font-extrabold text-text">
                Profil de vos réponses
            </h2>

            <p class="mt-1 text-xs leading-5 text-muted">
                Visualisation de vos réponses aux questions du diagnostic Primo-Entrepreneur.
            </p>

        </div>

        @if ($chartAnswers->isNotEmpty())

            <div class="relative h-72 w-full sm:h-80">
                <canvas id="primoAnswersChart"></canvas>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-center gap-4 text-xs text-muted">

                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>
                    Réponses enregistrées
                </div>

                <span>
                    {{ $chartAnswers->count() }} question(s) représentée(s)
                </span>

            </div>

        @else

            <div class="rounded-lg bg-background px-4 py-8 text-center">

                <p class="text-sm font-semibold text-text">
                    Données détaillées indisponibles
                </p>

                <p class="mt-1 text-xs text-muted">
                    Les réponses individuelles ne peuvent pas être représentées dans un graphique.
                </p>

            </div>

        @endif

    </div>


    {{-- INFORMATIONS DU BÉNÉFICIAIRE --}}
    <div class="mb-5 rounded-xl border border-border bg-white p-4 shadow-sm sm:p-5">

        <div class="mb-3 border-b border-border pb-2">
            <h2 class="text-base font-extrabold text-text">
                Informations du dossier
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            <div class="rounded-lg bg-background p-3">
                <p class="mb-1 text-xs font-medium text-muted">
                    Bénéficiaire
                </p>

                <p class="text-sm font-bold text-text">
                    {{ $journey->beneficiary->first_name }}
                    {{ $journey->beneficiary->last_name }}
                </p>
            </div>

            <div class="rounded-lg bg-background p-3">
                <p class="mb-1 text-xs font-medium text-muted">
                    Date du diagnostic
                </p>

                <p class="text-sm font-bold text-text">
                    {{ $result->generated_at?->format('d/m/Y') ?? 'Non renseignée' }}
                </p>
            </div>

            <div class="rounded-lg bg-background p-3">
                <p class="mb-1 text-xs font-medium text-muted">
                    Référence du résultat
                </p>

                <p class="text-sm font-bold text-text">
                    {{ $result->result_code ?? 'Non renseignée' }}
                </p>
            </div>

            <div class="rounded-lg bg-background p-3">
                <p class="mb-1 text-xs font-medium text-muted">
                    Nombre de questions évaluées
                </p>

                <p class="text-sm font-bold text-text">
                    {{ data_get($result->details, 'question_count', 'Non renseigné') }}
                </p>
            </div>

        </div>

    </div>


    {{-- ORIENTATION ET RECOMMANDATIONS --}}
    <div class="rounded-xl border border-border bg-white p-4 shadow-sm sm:p-5">

        <div class="mb-3 border-b border-border pb-2">
            <h2 class="text-base font-extrabold text-text">
                Orientation et recommandations
            </h2>
        </div>

        <p class="text-sm leading-6 text-text">
            {{ $result->recommendation
                ?: 'Aucune recommandation complémentaire n’a été définie pour ce résultat.' }}
        </p>

        @if ($result->target_journey_type)
            <div class="mt-3 rounded-lg bg-primary-light p-3">

                <p class="mb-1 text-xs font-semibold text-primary-dark">
                    Orientation proposée
                </p>

                <p class="text-sm font-bold text-text">
                    {{ $result->target_journey_type }}
                </p>

            </div>
        @endif

    </div>


    {{-- HISTORIQUE --}}
    <div class="mt-5 text-center">

        <p class="text-xs leading-5 text-muted">
            Ce diagnostic est conservé dans l'historique de votre parcours.
        </p>

    </div>


    {{-- ACCÈS À L'ESPACE DE SUIVI --}}
    <div class="mt-5 flex justify-center">

        <a
            href="{{ route('beneficiary.tracking') }}"
            class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark sm:w-auto"
        >
            Accéder au suivi de mon parcours
        </a>

    </div>

</div>

@endsection


{{-- GRAPHIQUE CHART.JS --}}
@if ($chartAnswers->isNotEmpty())

    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const canvas = document.getElementById('primoAnswersChart');

                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                const answers = @json($chartAnswers);

                new Chart(canvas, {

                    type: 'line',

                    data: {
labels: answers.map((answer, index) => 'Q' + (index + 1)),

datasets: [{
    label: 'Réponses',
    data: answers.map(answer => answer.score),
    borderColor: '#00A8E8',
    backgroundColor: 'rgba(0, 168, 232, 0.10)',
    borderWidth: 3,
    pointRadius: 4,
    tension: 0.35,
    fill: true
}]
                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        },

                        plugins: {

                            legend: {
                                display: false
                            },

                            tooltip: {

                                backgroundColor: '#17212B',

                                padding: 12,

                                callbacks: {

                                    title: function (items) {

                                        const answer = answers[items[0].dataIndex];

                                        return answer.label;
                                    },

                                    label: function (context) {

                                        return 'Réponse : ' + context.parsed.y;
                                    }

                                }

                            }

                        },

                        scales: {

                            y: {

                                beginAtZero: true,

                                title: {
                                    display: true,
                                    text: 'Valeur de réponse'
                                },

                                grid: {
                                    color: '#E5EDF2'
                                }

                            },

                            x: {

                                title: {
                                    display: true,
                                    text: 'Questions'
                                },

                                grid: {
                                    display: false
                                },

                                ticks: {
                                    maxRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: 14
                                }

                            }

                        }

                    }

                });

            });
        </script>

    @endpush

@endif
