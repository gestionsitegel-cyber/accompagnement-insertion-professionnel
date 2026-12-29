
@extends('layouts.public')

@section('title', 'Résultat — Insertion professionnelle')

@section('content')
@php
    $answers = $questionnaireSession->answers ?? collect();

    $resultLabel = data_get($score?->metadata, 'result_label')
        ?? $score?->level
        ?? 'Résultat non disponible';

    $resultDescription = data_get($score?->metadata, 'description')
        ?? data_get($score?->metadata, 'result_description');

    $scoreValue = (float) ($score?->score ?? 0);
    $maxScore = (float) ($score?->max_score ?? 36);
    $percentage = (float) ($score?->percentage ?? 0);

    $completedAt = $questionnaireSession->completed_at;
@endphp

<div class="min-h-[calc(100vh-80px)] bg-[#F8FBFD] px-4 py-6 sm:px-6">
    <div class="mx-auto max-w-5xl space-y-6">

        {{-- EN-TÊTE --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-[#008EC4]">
                    Parcours bénéficiaire
                </p>

                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#17212B] sm:text-3xl">
                    Résultat du questionnaire
                </h1>

                <p class="mt-1 text-sm text-[#64748B]">
                    Insertion professionnelle
                </p>
            </div>

            <a href="{{ route('beneficiary.tracking') }}"
               class="inline-flex items-center justify-center rounded-xl border border-[#E5EDF2] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155] transition hover:bg-[#F1F7FA]">
                ← Retour au suivi
            </a>
        </div>

        {{-- IDENTITÉ --}}
        <div class="rounded-2xl border border-[#E5EDF2] bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">
                        Bénéficiaire
                    </p>

                    <h2 class="mt-1 text-lg font-bold text-[#17212B]">
                        {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                    </h2>
                </div>

                <div class="sm:text-right">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">
                        Référence du dossier
                    </p>

                    <p class="mt-1 font-bold text-[#008EC4]">
                        {{ $beneficiary->reference }}
                    </p>
                </div>
            </div>

            @if($completedAt)
                <p class="mt-3 border-t border-[#E5EDF2] pt-3 text-xs text-[#64748B]">
                    Questionnaire terminé le
                    {{ $completedAt->format('d/m/Y à H:i') }}
                </p>
            @endif
        </div>

        {{-- RÉSULTAT GLOBAL --}}
        <div class="overflow-hidden rounded-2xl border border-[#BFEAF9] bg-white shadow-sm">
            <div class="border-b border-[#D9F1FA] bg-[#EAF8FD] px-5 py-4">
                <p class="text-sm font-semibold text-[#008EC4]">
                    Votre résultat
                </p>

                <h2 class="mt-1 text-xl font-extrabold text-[#17212B]">
                    {{ $resultLabel }}
                </h2>
            </div>

            <div class="grid gap-6 p-5 sm:grid-cols-[1fr_auto] sm:items-center">
                <div>
                    @if($resultDescription)
                        <p class="text-sm leading-6 text-[#475569]">
                            {{ $resultDescription }}
                        </p>
                    @else
                        <p class="text-sm leading-6 text-[#475569]">
                            Ce résultat présente votre niveau actuel de préparation
                            à l'insertion professionnelle.
                        </p>
                    @endif

                    <p class="mt-4 text-xs text-[#64748B]">
                        Ce résultat permet de mieux comprendre votre situation
                        et d'orienter les prochaines étapes de votre accompagnement.
                    </p>
                </div>

                <div class="flex flex-col items-center justify-center rounded-2xl bg-[#F3FAFD] px-8 py-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">
                        Score obtenu
                    </p>

                    <p class="mt-1 text-4xl font-extrabold tabular-nums text-[#008EC4]">
                        {{ rtrim(rtrim(number_format($scoreValue, 2, '.', ''), '0'), '.') }}
                        <span class="text-xl text-[#64748B]">/ {{ number_format($maxScore, 0) }}</span>
                    </p>

                    <p class="mt-1 text-sm font-semibold text-[#475569]">
                        {{ number_format($percentage, 1, ',', ' ') }} %
                    </p>
                </div>
            </div>

            <div class="px-5 pb-5">
                <div class="h-2.5 overflow-hidden rounded-full bg-[#E5EDF2]">
                    <div class="h-full rounded-full bg-[#00A8E8] transition-all"
                         style="width: {{ min(100, max(0, $percentage)) }}%">
                    </div>
                </div>
            </div>
        </div>

        {{-- RÉPONSES PAR SECTION --}}
        <div class="space-y-4">
            <div>
                <h2 class="text-xl font-extrabold text-[#17212B]">
                    Récapitulatif de vos réponses
                </h2>

                <p class="mt-1 text-sm text-[#64748B]">
                    Retrouvez ci-dessous les réponses enregistrées dans votre questionnaire.
                </p>
            </div>

            @forelse($sections as $section)
                <section class="overflow-hidden rounded-2xl border border-[#E5EDF2] bg-white shadow-sm">
                    <div class="border-b border-[#E5EDF2] bg-[#F8FBFD] px-5 py-4">
                        <h3 class="font-bold text-[#17212B]">
                            {{ $section->title }}
                        </h3>

                        @if($section->description)
                            <p class="mt-1 text-sm text-[#64748B]">
                                {{ $section->description }}
                            </p>
                        @endif
                    </div>

                    <div class="divide-y divide-[#E5EDF2]">
                        @foreach($section->questions as $question)
                            @php
                                $answer = $answers->firstWhere('question_id', $question->id);
                                $valueJson = $answer?->value_json ?? [];

                                $selectedOptionIds = collect(
                                    data_get($valueJson, 'option_ids', [])
                                );

                                $selectedOptions = $question->options
                                    ->whereIn('id', $selectedOptionIds);

                                $otherText = data_get($valueJson, 'other_text');

                                $singleOption = $answer?->questionOption;
                                $isMultiple = $question->question_type === 'multiple_choice';
                            @endphp

                            <div class="px-5 py-4">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold leading-6 text-[#17212B]">
                                            {{ $question->label }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#94A3B8]">
                                            {{ $question->code }}
                                        </p>
                                    </div>

                                    @if(preg_match('/^2A-[A-D][1-3]$/', $question->code))
                                        <span class="inline-flex w-fit shrink-0 rounded-full bg-[#EAF8FD] px-2.5 py-1 text-xs font-semibold text-[#008EC4]">
                                            Question notée
                                        </span>
                                    @else
                                        <span class="inline-flex w-fit shrink-0 rounded-full bg-[#F1F5F9] px-2.5 py-1 text-xs font-semibold text-[#64748B]">
                                            Information complémentaire
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-3 rounded-xl bg-[#F8FBFD] px-4 py-3">
                                    @if(!$answer)
                                        <p class="text-sm italic text-[#94A3B8]">
                                            Aucune réponse enregistrée.
                                        </p>

                                    @elseif($isMultiple)
                                        @if($selectedOptions->isNotEmpty())
                                            <ul class="space-y-1.5">
                                                @foreach($selectedOptions as $option)
                                                    <li class="flex items-start gap-2 text-sm text-[#334155]">
                                                        <span class="mt-0.5 text-[#008EC4]">✓</span>
                                                        <span>{{ $option->label }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p class="text-sm text-[#334155]">
                                                {{ $answer->value ?? 'Réponse enregistrée' }}
                                            </p>
                                        @endif

                                    @elseif($singleOption)
                                        <p class="text-sm font-medium text-[#334155]">
                                            {{ $singleOption->label }}
                                        </p>

                                    @elseif($answer->value)
                                        <p class="whitespace-pre-line text-sm text-[#334155]">
                                            {{ $answer->value }}
                                        </p>

                                    @else
                                        <p class="text-sm italic text-[#94A3B8]">
                                            Réponse enregistrée.
                                        </p>
                                    @endif

                                    @if($otherText)
                                        <div class="mt-3 border-t border-[#E5EDF2] pt-3">
                                            <p class="text-xs font-semibold text-[#64748B]">
                                                Précision apportée
                                            </p>

                                            <p class="mt-1 whitespace-pre-line text-sm text-[#334155]">
                                                {{ $otherText }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="rounded-2xl border border-[#E5EDF2] bg-white p-6 text-center">
                    <p class="text-sm text-[#64748B]">
                        Aucun détail de réponse disponible.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- ACTIONS --}}
        <div class="flex flex-col gap-3 border-t border-[#E5EDF2] pt-5 sm:flex-row sm:justify-between">
            <a href="{{ route('beneficiary.tracking') }}"
               class="inline-flex items-center justify-center rounded-xl border border-[#E5EDF2] bg-white px-5 py-3 text-sm font-semibold text-[#334155] transition hover:bg-[#F1F7FA]">
                Retour à mon suivi
            </a>

            <p class="self-center text-center text-xs text-[#64748B] sm:text-right">
                Votre questionnaire a bien été enregistré.
            </p>
        </div>

    </div>
</div>
@endsection
