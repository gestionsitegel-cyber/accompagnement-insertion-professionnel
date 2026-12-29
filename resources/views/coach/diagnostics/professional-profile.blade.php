@extends('layouts.coach')

@section('title', 'Profil professionnel du bénéficiaire')

@section('content')

<div class="relative z-10 mx-auto max-w-4xl px-4 pt-8 pb-6 sm:pt-10 sm:pb-8">

    <div class="mb-4">

        <h1 class="text-2xl font-extrabold tracking-tight text-text sm:text-3xl">
            Profil professionnel du bénéficiaire
        </h1>

        <p class="mt-1 max-w-3xl text-sm leading-6 text-muted">
            Retrouvez les informations et les réponses enregistrées lors du diagnostic professionnel.
            Cette consultation est en lecture seule.
        </p>

    </div>

<div class="mb-4 rounded-xl border border-primary/20 bg-primary-light px-4 py-3">

    <p class="text-sm font-bold text-primary-dark">
        Diagnostic professionnel validé
    </p>

    <p class="mt-0.5 text-xs text-muted">
        Finalisé le
        {{ $questionnaireSession->completed_at?->format('d/m/Y à H:i') ?? 'Date non renseignée' }}
    </p>

    <p class="mt-1 text-xs text-muted">
        Le parcours du bénéficiaire reste en cours.
    </p>

</div>

    {{-- INFORMATIONS DU BÉNÉFICIAIRE --}}

    <div class="mb-4 rounded-xl border border-border bg-white p-4 shadow-sm">

        <h2 class="mb-3 text-base font-extrabold text-text">
            Informations du bénéficiaire
        </h2>

        <div class="grid gap-3 sm:grid-cols-2">

            <div class="rounded-lg bg-background px-3 py-2.5">

                <p class="text-xs font-medium text-muted">
                    Nom complet
                </p>

                <p class="mt-0.5 text-sm font-semibold text-text">
                    {{ $beneficiary->first_name }}
                    {{ $beneficiary->last_name }}
                </p>

            </div>

            <div class="rounded-lg bg-background px-3 py-2.5">

                <p class="text-xs font-medium text-muted">
                    Téléphone
                </p>

                <p class="mt-0.5 text-sm font-semibold text-text">
                    {{ $beneficiary->phone }}
                </p>

            </div>

        </div>

        <div class="rounded-lg bg-background px-3 py-2.5">

        <p class="text-xs font-medium text-muted">
            Parcours associé
        </p>

        <p class="mt-0.5 text-sm font-semibold text-text">
            Parcours professionnel #{{ $journey->id }}
        </p>

</div>

    </div>

    @php
        $stepTitles = [
            'P1' => 'Informations générales et état civil',
            'P2' => 'Formation et niveau académique',
            'P3' => 'Situation professionnelle et disponibilité',
            'P4' => 'Expériences et compétences métiers',
            'P5' => 'Besoins et projet professionnel',
        ];

        $departmentQuestion = $sections
            ->flatMap(fn ($section) => $section->questions)
            ->firstWhere('code', 'PRO_1_7_DEPARTMENT');

        $departmentAnswer = $departmentQuestion
            ? $answers->get($departmentQuestion->id)
            : null;

        $departmentCode = $departmentAnswer?->option?->code;

        $departmentLabel = $departmentAnswer?->option?->label;
    @endphp

    {{-- SECTIONS DU DIAGNOSTIC --}}

<div class="grid grid-cols-1 gap-4 py-3 md:grid-cols-2">

    @foreach ($sections as $section)
        <section class="rounded-xl border border-border bg-white p-4 shadow-sm">

            {{-- TITRE DE LA SECTION --}}

            <div class="mb-3 border-b border-border pb-2">

                <p class="mb-0.5 text-xs font-bold uppercase tracking-wider text-primary-dark">
                    {{ $section->code }}
                </p>

                <h2 class="text-base font-extrabold leading-snug text-text sm:text-lg">
                    {{ $stepTitles[$section->code] ?? $section->title }}
                </h2>

            </div>

            <div class="space-y-4">

                @foreach ($section->questions as $question)

                    @php
                        $displayValue = null;

                        $answer = $answers->get($question->id);

                        $value = $answer?->value;

                        $selectedOptionIds = $answer?->value_json['option_ids'] ?? [];

                        $selectedOptionCodes = $answer?->value_json['option_codes'] ?? [];

                        $otherText = $answer?->value_json['other_text'] ?? null;

                        $isDepartment = $question->code === 'PRO_1_7_DEPARTMENT';
                        $isCommune = $question->code === 'PRO_1_7_COMMUNE';
                        $isMultipleChoice = $question->question_type === 'multiple_choice';

                        $displayValues = [];

                        if ($isMultipleChoice) {
                            foreach ($question->options as $option) {
                                if (
                                    in_array($option->id, $selectedOptionIds)
                                    || in_array($option->code, $selectedOptionCodes)
                                ) {
                                    $displayValues[] = $option->label;
                                }
                            }

                            if (filled($otherText)) {
                                $displayValues[] = 'Autre : '.$otherText;
                            }

                        } elseif ($question->question_type === 'single_choice') {
                            $displayValue = $answer?->option?->label;
                        }
                    @endphp

                    <div class="border-b border-border/60 pb-3 last:border-0 last:pb-0">

                        {{-- QUESTION --}}

                        <p class="mb-1.5 text-sm font-bold leading-5 text-text">
                            {{ $question->label }}
                        </p>

                        @if ($isMultipleChoice)

                            @if (count($displayValues))

                                <ul class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">

                                    @foreach ($displayValues as $displayValue)

                                        <li class="flex items-start gap-2 rounded-lg bg-background px-3 py-2 text-sm text-slate-700">

                                            <span class="font-bold text-primary">
                                                •
                                            </span>

                                            <span>{{ $displayValue }}</span>

                                        </li>

                                    @endforeach

                                </ul>

                            @else

                                <p class="text-xs italic text-muted">
                                    Aucune réponse renseignée.
                                </p>

                            @endif

                        @elseif ($question->question_type === 'single_choice')

                            @if ($displayValue)

                                <p class="text-sm leading-5 text-slate-700">
                                    @if ($isCommune && $departmentLabel)
                                        {{ $displayValue }} ({{ $departmentLabel }})
                                    @else
                                        {{ $displayValue }}
                                    @endif
                                </p>

                                @if ($displayValue === 'Autre (à préciser)' && filled($otherText))
                                    <p class="mt-1 rounded-lg bg-background px-3 py-2 text-sm text-slate-700">
                                        <span class="font-semibold text-text">Précision :</span>
                                        {{ $otherText }}
                                    </p>
                                @endif

                            @else

                                <p class="text-xs italic text-muted">
                                    Aucune réponse renseignée.
                                </p>

                            @endif

                        @else

                            @if (filled($value))

                                <p class="whitespace-pre-line text-sm leading-5 text-slate-700">
                                    {{ $value }}
                                </p>

                            @else

                                <p class="text-xs italic text-muted">
                                    Aucune réponse renseignée.
                                </p>

                            @endif

                        @endif

                    </div>

                @endforeach

            </div>

        </section>

    @endforeach

    
    {{-- DOCUMENTS TRANSMIS --}}

    <section class="rounded-xl border border-border bg-white p-4 shadow-sm">

        <h2 class="mb-3 text-base font-extrabold text-text">
            Documents transmis
        </h2>

        @forelse ($documents as $document)

            <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-background px-3 py-2.5">

                <div class="min-w-0">

                    <p class="break-words text-sm font-semibold text-text">
                        {{ $document->original_name }}
                    </p>

                    <p class="mt-0.5 text-xs text-muted">
                        Document transmis le
                        {{ $document->created_at?->format('d/m/Y') }}
                    </p>

                </div>

                <span class="shrink-0 rounded-full border border-primary/20 bg-primary-light px-2.5 py-1 text-xs font-semibold text-primary-dark">
                    Enregistré
                </span>

            </div>

        @empty

            <p class="text-sm text-muted">
                Aucun CV n'a été transmis avec ce diagnostic.
            </p>

        @endforelse

    </section>

</div>




</div>

@endsection
