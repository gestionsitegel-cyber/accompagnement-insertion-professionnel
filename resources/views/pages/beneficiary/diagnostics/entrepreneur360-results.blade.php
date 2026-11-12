@extends('layouts.public')

@section('title', 'Résultats du diagnostic Entrepreneur 360°')

@section('content')
<div class="mx-auto max-w-5xl px-4 pt-24 relative z-10">
    <!-- <div class="max-w-5xl mx-auto px-4 pt-24 "> -->

    {{-- En-tête --}}
    <div class="mb-10 text-center">
        <p class="mb-2 text-sm font-semibold text-indigo-600">
            Votre parcours entrepreneurial
        </p>

        <h1 class="text-3xl font-bold text-gray-900">
            Résultats de votre diagnostic Entrepreneur 360°
        </h1>

        <p class="mt-3 text-gray-600">
            Voici une synthèse de la situation actuelle de votre entreprise.
        </p>
    </div>

    {{-- Résultat global --}}
    <div class="mb-10 rounded-2xl border border-indigo-100 bg-indigo-50 p-8 text-center">
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-700">
            Votre score global
        </p>

        <div class="my-4 text-6xl font-bold text-indigo-900">
            {{ number_format((float) ($globalScore?->percentage ?? $result->score), 2, ',', ' ') }} %
        </div>

        <h2 class="text-2xl font-bold text-gray-900">
            {{ $result->result_label }}
        </h2>

        @if ($result->recommendation)
            <p class="mx-auto mt-4 max-w-2xl leading-7 text-gray-700">
                {{ $result->recommendation }}
            </p>
        @endif
    </div>

    {{-- Informations du bénéficiaire --}}
    <div class="mb-10 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-bold text-gray-900">
            Informations du dossier
        </h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Bénéficiaire</p>
                <p class="font-semibold text-gray-900">
                    {{ $journey->beneficiary->first_name }}
                    {{ $journey->beneficiary->last_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Date du diagnostic</p>
                <p class="font-semibold text-gray-900">
                    {{ $result->generated_at?->format('d/m/Y') ?? 'Non renseignée' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Scores par section --}}
    <div class="mb-10">
        <h2 class="mb-6 text-2xl font-bold text-gray-900">
            Résultats détaillés par domaine
        </h2>

        <div class="space-y-5">
            @foreach ($sectionScores as $score)
                <div class="rounded-xl border border-gray-200 bg-white p-5">

                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-semibold text-gray-900">
                            {{ $score->section?->title ?? $score->score_key }}
                        </h3>

                        <span class="font-bold text-indigo-700">
                            {{ number_format((float) $score->percentage, 2, ',', ' ') }} %
                        </span>
                    </div>

                    <div class="h-3 w-full overflow-hidden rounded-full bg-gray-100">
                        <div
                            class="h-full rounded-full bg-indigo-600"
                            style="width: {{ max(0, min(100, (float) $score->percentage)) }}%"
                        ></div>
                    </div>

                    <p class="mt-2 text-sm text-gray-500">
                        Score obtenu :
                        {{ number_format((float) $score->score, 2, ',', ' ') }}
                        /
                        {{ number_format((float) $score->max_score, 2, ',', ' ') }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recommandation --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-3 text-xl font-bold text-gray-900">
            Orientation et recommandations
        </h2>

        <p class="leading-7 text-gray-700">
            {{ $result->recommendation ?: 'Aucune recommandation complémentaire n’a été définie pour ce résultat.' }}
        </p>
    </div>

    <div class="mt-10 text-center">
        <p class="text-sm text-gray-500">
            Ce diagnostic est conservé dans l'historique de votre parcours.
        </p>
    </div>


    {{-- Accès à l'espace de suivi --}}
    <div class="mt-10 flex justify-center">
        <a
            href="{{ route('beneficiary.tracking') }}"
            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-7 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
            Accéder au suivi de mon parcours
        </a>
    </div>
</div>
@endsection