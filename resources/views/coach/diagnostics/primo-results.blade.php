
@extends('layouts.coach')

@section('title', 'Résultats du diagnostic Primo')

@section('content')

@php
    $beneficiary = $journey->beneficiary;

    $answers = $result->questionnaireSession
        ->answers()
        ->with('question')
        ->get()
        ->sortBy(fn ($answer) => $answer->question?->sort_order ?? $answer->question_id)
        ->values();

    $labels = $answers->map(
        fn ($answer) => $answer->question?->label ?? 'Question'
    );

    $scores = $answers->map(
        fn ($answer) => (int) ($answer->numeric_value ?? 0)
    );
@endphp

<div class="space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-primary">
                Espace Coach / Diagnostics
            </p>

            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-text">
                Résultats du diagnostic Primo
            </h1>

            <p class="mt-1 text-sm text-muted">
                Résultats de l'évaluation entrepreneuriale du bénéficiaire.
            </p>
        </div>

        <a
            href="{{ route('coach.diagnostics.primo.show', ['beneficiary' => $beneficiary->id]) }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-border bg-white px-4 py-2.5 text-sm font-semibold text-text transition hover:bg-slate-50"
        >
            <span aria-hidden="true">←</span>
            Retour au diagnostic
        </a>

    </div>

    {{-- IDENTITÉ DU BÉNÉFICIAIRE --}}
    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">
                    Bénéficiaire évalué
                </p>

                <h2 class="mt-1 text-lg font-bold text-text">
                    {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Référence : {{ $beneficiary->reference }}
                </p>
            </div>

            <div class="text-sm text-muted">
                <p>
                    <span class="font-semibold text-text">Parcours :</span>
                    {{ $journey->journey_type }}
                </p>

                <p class="mt-1">
                    <span class="font-semibold text-text">Évaluation :</span>
                    Terminée
                </p>
            </div>

        </div>

    </div>

    {{-- RÉSULTAT GLOBAL --}}
    <div class="grid gap-4 md:grid-cols-3">

        <div class="rounded-2xl border border-border bg-white p-5 shadow-sm md:col-span-2">

            <p class="text-xs font-semibold uppercase tracking-wide text-muted">
                Résultat obtenu
            </p>

            <h2 class="mt-2 text-xl font-extrabold text-primary">
                {{ $result->result_label }}
            </h2>

            @if($result->recommendation)
                <p class="mt-3 text-sm leading-6 text-muted">
                    {{ $result->recommendation }}
                </p>
            @endif

            @if($result->action)
                <p class="mt-3 text-sm">
                    <span class="font-semibold text-text">Action :</span>
                    {{ $result->action }}
                </p>
            @endif

            @if($result->target_journey_type)
                <p class="mt-2 text-sm">
                    <span class="font-semibold text-text">Parcours cible :</span>
                    {{ $result->target_journey_type }}
                </p>
            @endif

        </div>

        <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

            <p class="text-xs font-semibold uppercase tracking-wide text-muted">
                Score global
            </p>

            <div class="mt-3 flex items-end gap-2">
                <span class="text-4xl font-extrabold tracking-tight text-primary">
                    {{ number_format((float) $result->score, 0, ',', ' ') }}
                </span>

                <span class="mb-1 text-sm font-medium text-muted">
                    / 112
                </span>
            </div>

            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-primary transition-all"
                    style="width: {{ min(100, max(0, (float) $percentage)) }}%"
                ></div>
            </div>

            <p class="mt-2 text-sm font-semibold text-text">
                {{ number_format((float) $percentage, 1, ',', ' ') }} %
            </p>

            <p class="mt-1 text-xs text-muted">
                Sur un maximum de 112 points.
            </p>

        </div>

    </div>

    {{-- PROFIL DES RÉPONSES --}}
    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="text-base font-bold text-text">
                Profil des réponses
            </h2>

            <p class="mt-1 text-sm text-muted">
                Visualisation des scores obtenus pour chaque question.
            </p>
        </div>

        @if($answers->isNotEmpty())

            <div class="relative h-[420px] w-full">
                <canvas id="primoResultsChart"></canvas>
            </div>

        @else

            <div class="rounded-xl bg-slate-50 px-4 py-8 text-center">
                <p class="text-sm text-muted">
                    Aucune réponse enregistrée pour cette évaluation.
                </p>
            </div>

        @endif

    </div>

    {{-- DÉTAIL DES RÉPONSES --}}
    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="text-base font-bold text-text">
                Détail des réponses
            </h2>

            <p class="mt-1 text-sm text-muted">
                Consultez les réponses données par le bénéficiaire.
            </p>
        </div>

        @if($answers->isNotEmpty())

            <div class="space-y-3">

                @foreach($answers as $index => $answer)

                    <div class="rounded-xl border border-border p-4">

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">

                            <div class="flex gap-3">

                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-light text-xs font-bold text-primary">
                                    {{ $index + 1 }}
                                </span>

                                <div>
                                    <p class="text-sm font-semibold leading-6 text-text">
                                        {{ $answer->question?->label ?? 'Question indisponible' }}
                                    </p>

                                    <p class="mt-1 text-sm text-muted">
                                        {{ $answer->value ?? 'Aucune réponse textuelle enregistrée' }}
                                    </p>

                                    @php
                                        $otherText = data_get($answer->value_json, 'other_text');
                                    @endphp

                                    @if($otherText)
                                        <p class="mt-2 rounded-lg bg-slate-50 p-3 text-sm text-muted">
                                            <span class="font-semibold text-text">Précision :</span>
                                            {{ $otherText }}
                                        </p>
                                    @endif
                                </div>

                            </div>

                            @if($answer->numeric_value !== null)
                                <span class="shrink-0 rounded-lg bg-light px-3 py-1.5 text-xs font-bold text-primary">
                                    {{ $answer->numeric_value }} / 4
                                </span>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <p class="text-sm text-muted">
                Aucun détail de réponse disponible.
            </p>

        @endif

    </div>

</div>

@endsection

@if($answers->isNotEmpty())
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const canvas = document.getElementById('primoResultsChart');

                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                new Chart(canvas, {
                    type: 'line',

                    data: {
                        labels: @json($labels),

                        datasets: [{
                            label: 'Score obtenu',
                            data: @json($scores),

                            borderColor: '#00A8E8',
                            backgroundColor: 'rgba(0, 168, 232, 0.12)',

                            borderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5,

                            fill: true,
                            tension: 0.3
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        scales: {
                            y: {
                                beginAtZero: true,
                                min: 0,
                                max: 4,
                                ticks: {
                                    stepSize: 1
                                },
                                title: {
                                    display: true,
                                    text: 'Score'
                                }
                            },

                            x: {
                                ticks: {
                                    display: false
                                }
                            }
                        },

                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom'
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
@endif
