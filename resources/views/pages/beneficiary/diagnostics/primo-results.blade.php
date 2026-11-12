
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
