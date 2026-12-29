@extends('layouts.public')

@section('title', 'Résultats – Entreprise en activité')

@section('content')

@php
    $score = $globalScore?->score ?? $result->score ?? 0;
    $maxScore = $globalScore?->max_score ?? 36;
    $percentage = $globalScore?->percentage ?? (
        $maxScore > 0 ? ($score / $maxScore) * 100 : 0
    );

    $score = round((float) $score, 2);
    $maxScore = round((float) $maxScore, 2);
    $percentage = round((float) $percentage, 1);

    $sectionNames = [
        'A' => 'Gestion financière',
        'B' => 'Marché et ventes',
        'C' => 'Production et organisation',
        'D' => 'Formalisation et financement',
    ];
@endphp

<div class="min-h-[calc(100vh-80px)] bg-[#F8FBFD] px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-4xl">

        {{-- EN-TÊTE --}}
        <div class="mb-6 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#EAF8FD] text-3xl text-[#008EC4]">
                ✓
            </div>

            <p class="mb-2 text-xs font-bold uppercase tracking-widest text-[#008EC4]">
                Questionnaire terminé
            </p>

            <h1 class="text-2xl font-extrabold tracking-tight text-[#17212B] sm:text-3xl">
                Résultats de votre évaluation
            </h1>

            <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-[#64748B]">
                Votre questionnaire Entreprise en activité a été enregistré.
                Voici une synthèse de votre évaluation.
            </p>
        </div>

        {{-- SCORE GLOBAL --}}
        <div class="mb-6 rounded-2xl border border-[#E5EDF2] bg-white p-6 shadow-sm sm:p-8">
            <div class="text-center">
                <p class="text-sm font-semibold text-[#64748B]">
                    Votre score global
                </p>

                <div class="mt-3 flex items-baseline justify-center gap-2">
                    <span class="text-5xl font-extrabold tracking-tight text-[#008EC4] sm:text-6xl">
                        {{ $score }}
                    </span>

                    <span class="text-lg font-semibold text-[#94A3B8]">
                        / {{ $maxScore }}
                    </span>
                </div>

                <div class="mx-auto mt-5 max-w-md">
                    <div class="h-3 overflow-hidden rounded-full bg-[#EAF8FD]">
                        <div
                            class="h-full rounded-full bg-[#00A8E8] transition-all"
                            style="width: {{ min(100, max(0, $percentage)) }}%"
                        ></div>
                    </div>

                    <p class="mt-2 text-sm font-bold text-[#008EC4]">
                        {{ $percentage }} %
                    </p>
                </div>
            </div>

            <div class="mt-7 rounded-xl border border-[#E5EDF2] bg-[#F8FBFD] p-5 text-center">
                <p class="mb-2 text-xs font-bold uppercase tracking-wider text-[#64748B]">
                    Niveau de gestion
                </p>

                <h2 class="text-xl font-extrabold text-[#17212B]">
                    {{ $result->result_label }}
                </h2>

                @if ($result->result_code)
                    <p class="mt-2 text-xs text-[#94A3B8]">
                        Référence : {{ $result->result_code }}
                    </p>
                @endif
            </div>
        </div>

        {{-- RECOMMANDATION --}}
        @if ($result->recommendation)
            <div class="mb-6 rounded-2xl border border-[#E5EDF2] bg-white p-6">
                <div class="mb-3 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF8FD] text-lg text-[#008EC4]">
                        <span aria-hidden="true">↗</span>
                    </div>

                    <h2 class="text-lg font-bold text-[#17212B]">
                        Orientation proposée
                    </h2>
                </div>

                <p class="text-sm leading-7 text-[#64748B]">
                    {{ $result->recommendation }}
                </p>
            </div>
        @endif

        {{-- DÉTAIL PAR SECTION --}}
        <div class="mb-6 rounded-2xl border border-[#E5EDF2] bg-white p-6 sm:p-7">
            <div class="mb-6">
                <h2 class="text-lg font-extrabold text-[#17212B]">
                    Détail de votre évaluation
                </h2>

                <p class="mt-1 text-sm text-[#64748B]">
                    Voici la répartition de votre score par domaine.
                </p>
            </div>

            <div class="space-y-6">
                @forelse ($sectionScores as $sectionScore)
                    @php
                        $sectionCode = $sectionScore->section?->code;

                        $sectionName = $sectionNames[$sectionCode]
                            ?? $sectionScore->section?->title
                            ?? 'Section';

                        $sectionPercentage = (float) (
                            $sectionScore->percentage ?? 0
                        );
                    @endphp

                    <div>
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-[#17212B]">
                                    {{ $sectionName }}
                                </h3>

                                <p class="text-xs text-[#94A3B8]">
                                    {{ $sectionScore->section?->code }}
                                </p>
                            </div>

                            <div class="text-right">
                                <span class="text-sm font-extrabold text-[#008EC4]">
                                    {{ rtrim(rtrim(number_format((float) $sectionScore->score, 2, '.', ''), '0'), '.') }}
                                </span>

                                <span class="text-xs text-[#94A3B8]">
                                    / {{ rtrim(rtrim(number_format((float) $sectionScore->max_score, 2, '.', ''), '0'), '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-[#EAF8FD]">
                            <div
                                class="h-full rounded-full bg-[#00A8E8]"
                                style="width: {{ min(100, max(0, $sectionPercentage)) }}%"
                            ></div>
                        </div>

                        <p class="mt-1 text-right text-xs text-[#64748B]">
                            {{ number_format($sectionPercentage, 1, ',', ' ') }} %
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-[#64748B]">
                        Aucun détail de section n'est disponible.
                    </p>
                @endforelse
            </div>
        </div>

        {{-- INFORMATIONS DU DOSSIER --}}
        <div class="mb-6 rounded-2xl border border-[#E5EDF2] bg-white p-6">
            <h2 class="mb-3 text-base font-bold text-[#17212B]">
                Votre dossier
            </h2>

            <p class="text-sm leading-6 text-[#64748B]">
                Votre questionnaire a été finalisé et votre dossier a été transmis
                à l'administration pour la suite du traitement.
            </p>

            @if ($journey->beneficiary)
                <div class="mt-4 rounded-xl bg-[#F8FBFD] p-4">
                    <p class="text-xs text-[#64748B]">
                        Bénéficiaire
                    </p>

                    <p class="mt-1 text-sm font-bold text-[#17212B]">
                        {{ $journey->beneficiary->first_name }}
                        {{ $journey->beneficiary->last_name }}
                    </p>

                    @if ($journey->beneficiary->reference)
                        <p class="mt-2 text-xs text-[#64748B]">
                            Référence du dossier :
                            <span class="font-bold text-[#008EC4]">
                                {{ $journey->beneficiary->reference }}
                            </span>
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- ACTION --}}
        <div class="flex justify-center">
            <a
                href="{{ route('beneficiary.tracking') }}"
                class="inline-flex w-full items-center justify-center rounded-xl bg-[#00A8E8] px-6 py-3.5 text-sm font-bold text-white transition hover:bg-[#008EC4] sm:w-auto"
            >
                Consulter le suivi de mon dossier
                <span class="ml-2" aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</div>

@endsection