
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
         SCORES PAR SECTION
    ========================================== --}}

    <div class="mb-7">

        <div class="mb-4">

            <p class="mb-1 text-xs font-bold uppercase tracking-[0.14em] text-primary">
                Analyse détaillée
            </p>

            <h2 class="text-xl font-extrabold tracking-tight text-text sm:text-2xl">
                Résultats détaillés par domaine
            </h2>

        </div>

        <div class="grid gap-3 sm:grid-cols-2">

            @foreach ($sectionScores as $score)

                <div class="rounded-xl border border-border bg-white p-4 shadow-sm">

                    <div class="mb-3 flex flex-wrap items-start justify-between gap-2">

                        <h3 class="text-sm font-bold leading-5 text-text">
                            {{ $score->section?->title ?? $score->score_key }}
                        </h3>

                        <span class="shrink-0 rounded-lg bg-primary-light px-2.5 py-1 text-xs font-extrabold tabular-nums text-primary-dark">
                            {{ number_format((float) $score->percentage, 2, ',', ' ') }} %
                        </span>

                    </div>

                    <div class="h-2 w-full overflow-hidden rounded-full bg-background">

                        <div
                            class="h-full rounded-full bg-primary transition-all duration-500"
                            style="width: {{ max(0, min(100, (float) $score->percentage)) }}%"
                        ></div>

                    </div>

                    <p class="mt-2 text-xs leading-5 text-muted">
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

@endsection
