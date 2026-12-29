
@extends('layouts.public')

@section('title', 'Résultats du diagnostic Entrepreneur 360°')

@section('content')

<div class="relative z-10 mx-auto max-w-5xl px-4 pb-10 pt-24 sm:pb-12">

    {{-- =========================================
         EN-TÊTE
    ========================================== --}}

    <div class="mb-7 text-center">
        
        <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-text sm:text-3xl">
            Résultats de votre diagnostic Entrepreneur 360°
        </h1>

        <p class="mx-auto mt-2 max-w-2xl text-sm leading-6 text-muted sm:text-base">
            Voici une synthèse de la situation actuelle de votre entreprise.
        </p>

    </div>


    {{-- =========================================
         RÉSULTAT GLOBAL
    ========================================== --}}

    <div class="mb-6 rounded-2xl border border-primary/15 bg-primary-light/50 p-5 text-center sm:p-6">

        <p class="text-xs font-bold uppercase tracking-[0.14em] text-primary-dark">
            Votre score global
        </p>

        <div class="my-3 text-5xl font-extrabold tracking-tight text-primary-dark sm:text-6xl">
            {{ number_format((float) ($globalScore?->percentage ?? $result->score), 2, ',', ' ') }} %
        </div>

        <h2 class="text-xl font-extrabold text-text sm:text-2xl">
            {{ $result->result_label }}
        </h2>

        @if ($result->recommendation)
            <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-text sm:text-base sm:leading-7">
                {{ $result->recommendation }}
            </p>
        @endif

    </div>


    {{-- =========================================
         INFORMATIONS DU BÉNÉFICIAIRE
    ========================================== --}}

    <div class="mb-7 rounded-2xl border border-border bg-white p-5 shadow-sm">

        <div class="mb-4 flex items-center gap-2">

            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm4 13v-2a4 4 0 00-3-3.87"/>
                </svg>

            </div>

            <h2 class="text-base font-extrabold text-text">
                Informations du dossier
            </h2>

        </div>

        <div class="grid gap-4 sm:grid-cols-2">

            <div class="rounded-xl bg-background px-4 py-3">

                <p class="mb-1 text-xs font-medium text-muted">
                    Bénéficiaire
                </p>

                <p class="text-sm font-bold text-text">
                    {{ $journey->beneficiary->first_name }}
                    {{ $journey->beneficiary->last_name }}
                </p>

            </div>

            <div class="rounded-xl bg-background px-4 py-3">

                <p class="mb-1 text-xs font-medium text-muted">
                    Date du diagnostic
                </p>

                <p class="text-sm font-bold text-text">
                    {{ $result->generated_at?->format('d/m/Y') ?? 'Non renseignée' }}
                </p>

            </div>

        </div>

    </div>



{{-- =========================================
     SCORES PAR SECTION - DIAGRAMME À COURBES
========================================== --}}

<div class="mb-7">

    <div class="mb-4">
        <p class="mb-1 text-xs font-bold uppercase tracking-[0.14em] text-primary">
            Analyse détaillée
        </p>

        <h2 class="text-xl font-extrabold tracking-tight text-text sm:text-2xl">
            Résultats détaillés par domaine
        </h2>

        <p class="mt-2 text-sm leading-6 text-muted">
            Visualisez les performances de votre entreprise
            à travers les différentes dimensions évaluées.
        </p>
    </div>

    <div class="rounded-2xl border border-border bg-white p-4 shadow-sm sm:p-6">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-text">
                    Évolution des scores par domaine
                </h3>
                <p class="mt-1 text-xs text-muted">
                    Scores exprimés en pourcentage
                </p>
            </div>

            <span class="rounded-lg bg-primary-light px-3 py-1.5 text-xs font-bold text-primary-dark">
                Échelle : 0 à 100 %
            </span>
        </div>

        @if ($sectionScores->isNotEmpty())

            @php
                $chartLabels = $sectionScores->map(
                    fn ($score) => $score->section?->title ?? $score->score_key
                )->values();

                $chartValues = $sectionScores->map(
                    fn ($score) => max(0, min(100, (float) $score->percentage))
                )->values();
            @endphp

            <div class="relative w-full" style="height: 340px;">
                <canvas id="business360Chart"
                    role="img"
                    aria-label="Diagramme à courbes des scores par domaine du diagnostic Entrepreneur 360°">
                </canvas>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-center gap-5 border-t border-border pt-4">

                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>
                    <span class="text-xs font-medium text-muted">
                        Score obtenu
                    </span>
                </div>

                <p class="text-xs text-muted">
                    Survolez les points pour consulter les scores exacts.
                </p>

            </div>

        @else

            <div class="rounded-xl bg-background px-4 py-10 text-center">
                <p class="text-sm font-medium text-muted">
                    Aucun score détaillé disponible pour ce diagnostic.
                </p>
            </div>

        @endif

    </div>

    {{-- DÉTAIL DES SCORES --}}
    <div class="mt-4 grid gap-3 sm:grid-cols-2">

        @foreach ($sectionScores as $score)

            <div class="rounded-xl border border-border bg-white p-4">

                <div class="flex items-start justify-between gap-3">

                    <h3 class="text-sm font-bold leading-5 text-text">
                        {{ $score->section?->title ?? $score->score_key }}
                    </h3>

                    <span class="shrink-0 text-sm font-extrabold tabular-nums text-primary-dark">
                        {{ number_format((float) $score->percentage, 2, ',', ' ') }} %
                    </span>

                </div>

                <p class="mt-2 text-xs text-muted">
                    Score obtenu :
                    <span class="font-semibold text-text">
                        {{ number_format((float) $score->score, 2, ',', ' ') }}
                        /
                        {{ number_format((float) $score->max_score, 2, ',', ' ') }}
                    </span>
                </p>

            </div>

        @endforeach

    </div>

</div>



    {{-- =========================================
         ORIENTATION ET RECOMMANDATIONS
    ========================================== --}}

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-3 flex items-center gap-2">

            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

            </div>

            <h2 class="text-base font-extrabold text-text sm:text-lg">
                Orientation et recommandations
            </h2>

        </div>

        <p class="text-sm leading-6 text-text">
            {{ $result->recommendation ?: 'Aucune recommandation complémentaire n’a été définie pour ce résultat.' }}
        </p>

    </div>


    {{-- =========================================
         HISTORIQUE DU PARCOURS
    ========================================== --}}

    <div class="mt-6 text-center">

        <p class="text-xs leading-5 text-muted">
            Ce diagnostic est conservé dans l'historique de votre parcours.
        </p>

    </div>


    {{-- =========================================
         ACCÈS À L'ESPACE DE SUIVI
    ========================================== --}}

    <div class="mt-5 flex justify-center">

        <a
            href="{{ route('beneficiary.tracking') }}"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/30 focus:ring-offset-2 sm:w-auto"
        >

            Accéder au suivi de mon parcours

            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5l7 7-7 7"/>
            </svg>

        </a>

    </div>

</div>




@if ($sectionScores->isNotEmpty())

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const canvas = document.getElementById('business360Chart');

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const labels = {{ Illuminate\Support\Js::from($chartLabels) }};
            const values = {{ Illuminate\Support\Js::from($chartValues) }};

            new Chart(canvas, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Score obtenu',
                        data: values,

                        borderColor: '#00A8E8',
                        backgroundColor: 'rgba(0, 168, 232, 0.10)',

                        borderWidth: 3,
                        tension: 0.35,

                        fill: true,

                        pointRadius: 5,
                        pointHoverRadius: 8,

                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#00A8E8',
                        pointBorderWidth: 3,

                        pointHoverBackgroundColor: '#00A8E8',
                        pointHoverBorderColor: '#FFFFFF',
                        pointHoverBorderWidth: 2,
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },

                    plugins: {
                        legend: {
                            display: false,
                        },

                        tooltip: {
                            backgroundColor: '#17212B',
                            padding: 12,
                            displayColors: false,

                            callbacks: {
                                label: function (context) {
                                    return 'Score : ' +
                                        context.parsed.y.toFixed(2) + ' %';
                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            min: 0,
                            max: 100,

                            ticks: {
                                stepSize: 20,
                                callback: function (value) {
                                    return value + ' %';
                                },

                                color: '#64748B',
                                font: {
                                    size: 11
                                }
                            },

                            grid: {
                                color: '#E5EDF2',
                            },

                            border: {
                                display: false
                            }
                        },

                        x: {
                            ticks: {
                                color: '#64748B',
                                maxRotation: 45,
                                minRotation: 0,
                                autoSkip: false,
                                font: {
                                    size: 10
                                }
                            },

                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            }
                        }
                    }
                }
            });

        });
    </script>

@endif


@endsection
