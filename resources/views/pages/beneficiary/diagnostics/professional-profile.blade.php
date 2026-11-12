
@extends('layouts.public')

@section('title', 'Mon profil professionnel')

@section('content')
<div class="relative z-10 mx-auto max-w-4xl px-4 pt-24 pb-12">

    <div class="mb-8">
        <p class="mb-2 text-sm font-semibold text-indigo-600">
            MON ESPACE PERSONNEL
        </p>

        <h1 class="text-3xl font-bold text-gray-900">
            Mon profil professionnel
        </h1>

        <p class="mt-3 text-gray-600">
            Retrouvez les informations et les réponses enregistrées lors de votre diagnostic professionnel.
            Cette consultation est en lecture seule.
        </p>
    </div>

    <div class="mb-8 rounded-xl border border-green-200 bg-green-50 p-5">
        <p class="font-semibold text-green-800">
            Diagnostic professionnel terminé
        </p>

        <p class="mt-1 text-sm text-green-700">
            Finalisé le
            {{ $journey->completed_at?->format('d/m/Y à H:i') ?? 'Date non renseignée' }}
        </p>
    </div>

    <div class="mb-8 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-bold text-gray-900">
            Informations du bénéficiaire
        </h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Nom complet</p>
                <p class="font-semibold text-gray-900">
                    {{ $journey->beneficiary->first_name }}
                    {{ $journey->beneficiary->last_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Téléphone</p>
                <p class="font-semibold text-gray-900">
                    {{ $journey->beneficiary->phone }}
                </p>
            </div>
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

    @foreach ($sections as $section)
        <section class="mb-6 rounded-2xl border border-gray-200 bg-white p-6">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <p class="mb-1 text-sm font-semibold text-indigo-600">
                    {{ $section->code }}
                </p>

                <h2 class="text-xl font-bold text-gray-900">
                    {{ $stepTitles[$section->code] ?? $section->title }}
                </h2>
            </div>

            <div class="space-y-6">
                @foreach ($section->questions as $question)
                    @php
                        $answer = $answers->get($question->id);

                        $value = $answer?->value;

                        $selectedOptionIds = $answer?->value_json['option_ids'] ?? [];

                        $selectedOptionCodes = $answer?->value_json['option_codes'] ?? [];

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

                            $otherText = $answer?->value_json['other_text'] ?? null;

                            if ($otherText) {
                                $displayValues[] = 'Autre : '.$otherText;
                            }
                        } elseif ($question->question_type === 'single_choice') {
                            $displayValue = $answer?->option?->label;
                        }
                    @endphp

                    <div>
                        <p class="mb-2 font-semibold text-gray-800">
                            {{ $question->label }}
                        </p>

                        @if ($isMultipleChoice)
                            @if (count($displayValues))
                                <ul class="space-y-2">
                                    @foreach ($displayValues as $displayValue)
                                        <li class="flex items-start gap-2 text-gray-700">
                                            <span class="text-indigo-600">•</span>
                                            <span>{{ $displayValue }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm italic text-gray-400">
                                    Aucune réponse renseignée.
                                </p>
                            @endif

                        @elseif ($question->question_type === 'single_choice')
                            @if ($displayValue ?? false)
                                <p class="text-gray-700">
                                    @if ($isCommune && $departmentLabel)
                                        {{ $displayValue }} ({{ $departmentLabel }})
                                    @else
                                        {{ $displayValue }}
                                    @endif
                                </p>
                            @else
                                <p class="text-sm italic text-gray-400">
                                    Aucune réponse renseignée.
                                </p>
                            @endif

                        @else
                            @if (filled($value))
                                <p class="whitespace-pre-line text-gray-700">
                                    {{ $value }}
                                </p>
                            @else
                                <p class="text-sm italic text-gray-400">
                                    Aucune réponse renseignée.
                                </p>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- Documents transmis --}}
    <section class="mb-8 rounded-2xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-xl font-bold text-gray-900">
            Documents transmis
        </h2>

        @forelse ($documents as $document)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-100 p-4">
                <div>
                    <p class="font-semibold text-gray-800">
                        {{ $document->original_name }}
                    </p>

                    <p class="text-sm text-gray-500">
                        Document transmis le
                        {{ $document->created_at?->format('d/m/Y') }}
                    </p>
                </div>

                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                    Enregistré
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-500">
                Aucun CV n'a été transmis avec ce diagnostic.
            </p>
        @endforelse
    </section>

    <div class="flex flex-wrap gap-3">
        <a
            href="{{ route('beneficiary.tracking') }}"
            class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700"
        >
            Retour à mon espace de suivi
        </a>
    </div>

</div>
@endsection
