@extends('layouts.public')

@section('title', 'Questionnaire – Entreprise en activité')

@section('content')

@php
    $steps = $sections->values();
    $totalSteps = $steps->count();

    $fieldClass = 'w-full rounded-xl border border-[#E5EDF2] bg-white px-4 py-3 text-sm text-[#17212B] focus:border-[#00A8E8] focus:outline-none focus:ring-2 focus:ring-[#00A8E8]/10';
@endphp

<div class="min-h-[calc(100vh-80px)] bg-[#F8FBFD] px-4 py-6 sm:px-6">
    <div class="mx-auto max-w-4xl">

        {{-- EN-TÊTE --}}
        <div class="mb-6">
            <a href="{{ route('beneficiary.orientation') }}"
               class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-[#64748B] hover:text-[#008EC4]">
                <span aria-hidden="true">←</span>
                Retour à mon parcours
            </a>

            <div class="rounded-2xl border border-[#E5EDF2] bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-3 inline-flex rounded-full bg-[#EAF8FD] px-3 py-1 text-xs font-bold text-[#008EC4]">
                    QUESTIONNAIRE 2C
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-[#17212B] sm:text-3xl">
                    Entreprise en activité
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#64748B]">
                    Ce questionnaire permet de faire le point sur la gestion et le fonctionnement
                    de votre entreprise afin d'identifier ses acquis et ses besoins d'accompagnement.
                </p>

                <div class="mt-5 flex flex-wrap gap-3 text-xs text-[#64748B]">
                    <span class="rounded-lg bg-[#F8FBFD] px-3 py-2">
                        12 questions d'évaluation
                    </span>
                    <span class="rounded-lg bg-[#F8FBFD] px-3 py-2">
                        3 questions complémentaires
                    </span>
                    <span class="rounded-lg bg-[#F8FBFD] px-3 py-2">
                        Score maximal : 36 points
                    </span>
                </div>
            </div>
        </div>

        {{-- PROGRESSION --}}
        <div class="mb-5 rounded-2xl border border-[#E5EDF2] bg-white p-5">
            <div class="mb-2 flex items-center justify-between gap-3">
                <span class="text-sm font-semibold text-[#17212B]">
                    Progression du questionnaire
                </span>

                <span id="step-counter" class="text-sm font-bold text-[#008EC4]">
                    Étape 1 / {{ $totalSteps }}
                </span>
            </div>

            <div class="h-2 overflow-hidden rounded-full bg-[#EAF8FD]">
                <div id="progress-bar"
                     class="h-full rounded-full bg-[#00A8E8] transition-all duration-300"
                     style="width: {{ $totalSteps > 0 ? 100 / $totalSteps : 0 }}%">
                </div>
            </div>

            <div id="step-title" class="mt-3 text-sm font-semibold text-[#64748B]">
                {{ $steps->first()?->title }}
            </div>
        </div>

        {{-- FORMULAIRE --}}
        <form
            id="entreprise-activite-form"
            method="POST"
            action="{{ route('diagnostic.entreprise-activite-2c.submit') }}"
        >
            @csrf

            <input type="hidden"
                   name="questionnaire_session_id"
                   value="{{ $questionnaireSession->id }}">

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-bold">
                        Certaines réponses nécessitent votre attention.
                    </p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @foreach ($steps as $stepIndex => $section)
                <section
                    class="questionnaire-step {{ $stepIndex === 0 ? '' : 'hidden' }}"
                    data-step="{{ $stepIndex }}"
                    data-title="{{ $section->title }}"
                >
                    <div class="mb-5 rounded-2xl border border-[#E5EDF2] bg-white p-5 sm:p-7">

                        <div class="mb-6 border-b border-[#E5EDF2] pb-5">
                            <div class="mb-2 text-xs font-bold uppercase tracking-wider text-[#008EC4]">
                                Étape {{ $stepIndex + 1 }} sur {{ $totalSteps }}
                            </div>

                            <h2 class="text-xl font-extrabold text-[#17212B] sm:text-2xl">
                                {{ $section->title }}
                            </h2>

                            @if ($section->description)
                                <p class="mt-2 text-sm leading-6 text-[#64748B]">
                                    {{ $section->description }}
                                </p>
                            @endif
                        </div>

                        <div class="space-y-7">
                            @foreach ($section->questions as $questionIndex => $question)

                                @php
                                    $savedAnswer = $answers->get($question->id);
                                    $questionId = $question->id;

                                    $selectedOptionIds = [];

                                    if ($question->question_type === 'multiple_choice') {
                                        $selectedOptionIds = old(
                                            "answers.{$questionId}",
                                            $savedAnswer->value_json['option_ids'] ?? []
                                        );

                                        if (!is_array($selectedOptionIds)) {
                                            $selectedOptionIds = [];
                                        }
                                    } else {
                                        $selectedOptionIds = [
                                            old(
                                                "answers.{$questionId}",
                                                $savedAnswer->question_option_id ?? null
                                            )
                                        ];
                                    }

                                    $otherText = old(
                                        "answers_other.{$questionId}",
                                        $savedAnswer->value_json['other_text'] ?? ''
                                    );

                                    $otherOptionSelected = $question->options
                                        ->whereIn('id', $selectedOptionIds)
                                        ->contains('code', 'autre');
                                @endphp

                                <div class="question-block"
                                     data-question-id="{{ $questionId }}">

                                    <input type="hidden"
                                           name="answers_present[{{ $questionId }}]"
                                           value="1">

                                    <div class="mb-3">
                                        <label class="block text-sm font-bold leading-6 text-[#17212B]">
                                            {{ $question->label }}

                                            @if ($question->is_required)
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </label>

                                        @if ($question->description)
                                            <p class="mt-1 text-xs leading-5 text-[#64748B]">
                                                {{ $question->description }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($question->question_type === 'single_choice')
                                        <div class="space-y-2">
                                            @foreach ($question->options as $option)
                                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#E5EDF2] p-3 transition hover:border-[#00A8E8] hover:bg-[#F8FBFD]">
                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $questionId }}]"
                                                        value="{{ $option->id }}"
                                                        data-question-type="single_choice"
                                                        data-option-code="{{ $option->code }}"
                                                        class="mt-1 h-4 w-4 border-gray-300 text-[#00A8E8] focus:ring-[#00A8E8]"
                                                        @checked((string) ($selectedOptionIds[0] ?? '') === (string) $option->id)
                                                    >

                                                    <span class="text-sm leading-6 text-[#17212B]">
                                                        {{ $option->label }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>

                                    @elseif ($question->question_type === 'multiple_choice')
                                        <div class="space-y-2">
                                            @foreach ($question->options as $option)
                                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#E5EDF2] p-3 transition hover:border-[#00A8E8] hover:bg-[#F8FBFD]">
                                                    <input
                                                        type="checkbox"
                                                        name="answers[{{ $questionId }}][]"
                                                        value="{{ $option->id }}"
                                                        data-question-type="multiple_choice"
                                                        data-option-code="{{ $option->code }}"
                                                        class="mt-1 h-4 w-4 rounded border-gray-300 text-[#00A8E8] focus:ring-[#00A8E8]"
                                                        @checked(in_array((string) $option->id, array_map('strval', $selectedOptionIds), true))
                                                    >

                                                    <span class="text-sm leading-6 text-[#17212B]">
                                                        {{ $option->label }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- CHAMP DE PRÉCISION « AUTRE » --}}
                                    @if ($question->options->contains('code', 'autre'))
                                        <div
                                            class="other-answer mt-3 {{ $otherOptionSelected ? '' : 'hidden' }}"
                                            data-other-container="{{ $questionId }}"
                                        >
                                            <label class="mb-2 block text-xs font-bold text-[#64748B]">
                                                Précisez votre réponse
                                            </label>

                                            <input
                                                type="text"
                                                name="answers_other[{{ $questionId }}]"
                                                value="{{ $otherText }}"
                                                maxlength="1000"
                                                class="{{ $fieldClass }}"
                                                placeholder="Votre précision..."
                                            >
                                        </div>
                                    @endif

                                </div>

                                @if (!$loop->last)
                                    <div class="border-b border-[#E5EDF2]"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach

            {{-- NAVIGATION --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button
                    type="button"
                    id="previous-step"
                    class="hidden rounded-xl border border-[#E5EDF2] bg-white px-5 py-3 text-sm font-bold text-[#64748B] transition hover:bg-[#F8FBFD]"
                >
                    ← Précédent
                </button>

                <div class="flex flex-col gap-3 sm:ml-auto sm:flex-row">
                    <button
                        type="submit"
                        formaction="{{ route('diagnostic.entreprise-activite-2c.save-exit') }}"
                        formmethod="POST"
                        formnovalidate
                        class="rounded-xl border border-[#00A8E8] bg-white px-5 py-3 text-sm font-bold text-[#008EC4] transition hover:bg-[#EAF8FD]"
                    >
                        Enregistrer et quitter
                    </button>

                    <button
                        type="button"
                        id="next-step"
                        class="rounded-xl bg-[#00A8E8] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#008EC4]"
                    >
                        Suivant →
                    </button>

                    <button
                        type="submit"
                        id="submit-questionnaire"
                        class="hidden rounded-xl bg-[#008EC4] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0079A8]"
                    >
                        Terminer le questionnaire
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const steps = Array.from(document.querySelectorAll('.questionnaire-step'));
    const previousButton = document.getElementById('previous-step');
    const nextButton = document.getElementById('next-step');
    const submitButton = document.getElementById('submit-questionnaire');
    const progressBar = document.getElementById('progress-bar');
    const stepCounter = document.getElementById('step-counter');
    const stepTitle = document.getElementById('step-title');

    let currentStep = 0;

    function showStep(index) {
        currentStep = index;

        steps.forEach((step, i) => {
            step.classList.toggle('hidden', i !== index);
        });

        const progress = ((index + 1) / steps.length) * 100;

        progressBar.style.width = progress + '%';
        stepCounter.textContent = `Étape ${index + 1} / ${steps.length}`;
        stepTitle.textContent = steps[index].dataset.title;

        previousButton.classList.toggle('hidden', index === 0);
        nextButton.classList.toggle('hidden', index === steps.length - 1);
        submitButton.classList.toggle('hidden', index !== steps.length - 1);

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    nextButton.addEventListener('click', function () {
        if (currentStep < steps.length - 1) {
            showStep(currentStep + 1);
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStep > 0) {
            showStep(currentStep - 1);
        }
    });

    /*
     * Affichage conditionnel du champ « Autre ».
     */
    function updateOtherField(questionBlock) {
        const questionId = questionBlock.dataset.questionId;
        const container = questionBlock.querySelector(
            `[data-other-container="${questionId}"]`
        );

        if (!container) {
            return;
        }

        const selectedOther = Array.from(
            questionBlock.querySelectorAll('input:checked')
        ).some(input => input.dataset.optionCode === 'autre');

        container.classList.toggle('hidden', !selectedOther);
    }

    document.querySelectorAll('.question-block').forEach(block => {
        block.querySelectorAll('input[type="radio"], input[type="checkbox"]')
            .forEach(input => {
                input.addEventListener('change', () => updateOtherField(block));
            });

        updateOtherField(block);
    });

    showStep(0);
});
</script>

@endsection