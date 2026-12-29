
@extends('layouts.public')

@section('title', 'Questionnaire – Insertion professionnelle')

@section('content')

<div class="min-h-[calc(100vh-80px)] bg-background px-4 py-5 sm:px-6">
    <div class="mx-auto max-w-4xl">

        {{-- EN-TÊTE --}}
        <div class="mb-6">
            <a href="{{ route('beneficiary.tracking') }}"
               class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-primary">
                <span aria-hidden="true">←</span>
                Retour au suivi
            </a>

            <div class="mb-3 flex items-center justify-between gap-3">
                <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-primary">
                    QUESTIONNAIRE 2A
                </span>

                <span class="text-xs font-semibold text-muted">
                    Insertion professionnelle
                </span>
            </div>

            <h1 class="text-2xl font-extrabold tracking-tight text-text sm:text-3xl">
                Faisons le point sur votre projet professionnel
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-muted">
                Ce questionnaire nous permettra de mieux comprendre votre situation,
                vos compétences et votre préparation à l'insertion professionnelle.
            </p>
        </div>

        {{-- INFORMATIONS --}}
        <div class="mb-5 rounded-2xl border border-border bg-white p-4 sm:p-5">
            <p class="text-xs font-bold uppercase tracking-wide text-muted">
                Bénéficiaire
            </p>

            <p class="mt-1 font-bold text-text">
                {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
            </p>

            <p class="mt-1 text-xs text-muted">
                Référence : {{ $beneficiary->reference }}
            </p>
        </div>

        {{-- PROGRESSION --}}
        <div class="mb-5 rounded-2xl border border-border bg-white p-4 sm:p-5">
            <div class="mb-3 flex items-center justify-between">
                <span id="step-title" class="text-sm font-bold text-text">
                    Étape 1 sur 5
                </span>

                <span id="step-percentage" class="text-sm font-bold text-primary">
                    20 %
                </span>
            </div>

            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                <div id="progress-bar"
                     class="h-full rounded-full bg-primary transition-all duration-300"
                     style="width:20%">
                </div>
            </div>

            <div class="mt-4 grid grid-cols-5 gap-2">
                @foreach($sections as $index => $section)
                    <div class="step-indicator text-center" data-step="{{ $index }}">
                        <div class="step-circle mx-auto flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-muted">
                            {{ $index + 1 }}
                        </div>

                        <p class="mt-2 hidden text-[10px] font-semibold text-muted sm:block">
                            {{ $section->name }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ERREURS --}}
        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Certaines informations nécessitent votre attention.</p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULAIRE --}}
        <form id="diagnostic-form"
            action="{{ route('diagnostic.insertion-professionnelle-2a.submit') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <input type="hidden"
                   name="questionnaire_session_id"
                   value="{{ $questionnaireSession->id }}">

            @foreach($sections as $sectionIndex => $section)
                <section class="questionnaire-step {{ $sectionIndex === 0 ? '' : 'hidden' }}"
                         data-step="{{ $sectionIndex }}">

                    <div class="mb-5 rounded-2xl border border-border bg-white p-5 sm:p-7">

                        <div class="mb-6 border-b border-border pb-5">
                            <p class="text-xs font-bold uppercase tracking-wider text-primary">
                                Partie {{ $sectionIndex + 1 }}
                            </p>

                            <h2 class="mt-2 text-xl font-extrabold text-text">
                                {{ $section->name }}
                            </h2>

                            @if($section->description)
                                <p class="mt-2 text-sm leading-6 text-muted">
                                    {{ $section->description }}
                                </p>
                            @endif
                        </div>

                        <div class="space-y-7">
                            @foreach($section->questions->sortBy('sort_order') as $question)
                                @php
                                    $answer = $answers->get($question->id);
                                    $selectedOptionId = old(
                                        'answers.'.$question->id,
                                        $answer?->question_option_id
                                    );

                                    $selectedOptionIds = old(
                                        'answers.'.$question->id,
                                        $answer?->value_json['option_ids'] ?? []
                                    );

                                    $otherText = old(
                                        'answers_other.'.$question->id,
                                        $answer?->value_json['other_text'] ?? ''
                                    );

                                    $isOtherSelected = $answer?->value === 'autre'
                                        || (
                                            $question->question_type === 'single_choice'
                                            && $question->options->contains(
                                                fn($option) =>
                                                    (string) $option->id === (string) $selectedOptionId
                                                    && $option->code === 'autre'
                                            )
                                        );
                                @endphp

                                <div class="question-block"
     data-question-id="{{ $question->id }}"
     data-required="{{ $question->is_required ? '1' : '0' }}"
     data-max-selections="{{ data_get($question->metadata, 'max_selections', 0) }}">

                                    <div class="mb-3">
                                        <p class="font-bold leading-6 text-text">
                                            {{ $question->label }}
                                            @if($question->is_required)
                                                <span class="text-red-500">*</span>
                                            @endif
                                        </p>

                                        @if($question->description)
                                            <p class="mt-1 text-sm text-muted">
                                                {{ $question->description }}
                                            </p>
                                        @endif
                                    </div>

                                    @if($question->question_type === 'single_choice')
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            @foreach($question->options->sortBy('sort_order') as $option)
                                                <label class="choice-card flex cursor-pointer items-start gap-3 rounded-xl border border-border p-4 transition hover:border-primary/50 hover:bg-primary/5">

                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $question->id }}]"
                                                        value="{{ $option->id }}"
                                                        data-option-code="{{ $option->code }}"
                                                        class="mt-1 h-4 w-4 accent-[#00A8E8]"
                                                        @checked((string) $selectedOptionId === (string) $option->id)
                                                    >

                                                    <span class="text-sm font-medium leading-5 text-text">
                                                        {{ $option->label }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>

                                        @if(data_get($question->metadata, 'allow_other'))
                                            <div class="other-field mt-4 {{ $isOtherSelected ? '' : 'hidden' }}"
                                                 data-other-question="{{ $question->id }}">

                                                <label class="mb-2 block text-sm font-semibold text-text">
                                                    Précisez votre réponse
                                                </label>

                                                <input
                                                    type="text"
                                                    name="answers_other[{{ $question->id }}]"
                                                    value="{{ $otherText }}"
                                                    maxlength="500"
                                                    placeholder="Votre précision..."
                                                    class="w-full rounded-xl border border-border px-4 py-3 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                                                >
                                            </div>
                                        @endif

                                    @elseif($question->question_type === 'multiple_choice')
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            @foreach($question->options->sortBy('sort_order') as $option)
                                                <label class="choice-card flex cursor-pointer items-start gap-3 rounded-xl border border-border p-4 transition hover:border-primary/50 hover:bg-primary/5">

                                                    <input
                                                        type="checkbox"
                                                        name="answers[{{ $question->id }}][]"
                                                        value="{{ $option->id }}"
                                                        class="multiple-choice mt-1 h-4 w-4 accent-[#00A8E8]"
                                                        data-question="{{ $question->id }}"
                                                        @checked(in_array($option->id, $selectedOptionIds ?? []))
                                                    >

                                                    <span class="text-sm font-medium leading-5 text-text">
                                                        {{ $option->label }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif

                                    <input type="hidden"
                                           name="answers_present[]"
                                           value="{{ $question->id }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach

            {{-- NAVIGATION --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">

                <button type="button"
                        id="previous-button"
                        class="hidden rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-text transition hover:bg-slate-50">
                    ← Précédent
                </button>

                <div class="flex flex-col gap-3 sm:ml-auto sm:flex-row">
                    <button type="submit"
                            formaction="{{ route('diagnostic.insertion-professionnelle-2a.save-exit') }}"
                            formnovalidate
                            class="rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-text transition hover:bg-slate-50">
                        Enregistrer et quitter
                    </button>

                    <button type="button"
                            id="next-button"
                            class="rounded-xl bg-primary px-7 py-3 text-sm font-bold text-white transition hover:bg-[#008EC4]">
                        Continuer →
                    </button>

                    <button type="submit"
                            id="submit-button"
                            formaction="{{ route('diagnostic.insertion-professionnelle-2a.submit') }}"
                            class="hidden rounded-xl bg-primary px-7 py-3 text-sm font-bold text-white transition hover:bg-[#008EC4]">
                        Terminer le questionnaire
                    </button>
                </div>
            </div>
        </form>

        <p class="mt-6 text-center text-xs leading-5 text-muted">
            Vos réponses sont enregistrées dans votre dossier afin de faciliter votre accompagnement.
        </p>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const steps = [...document.querySelectorAll('.questionnaire-step')];
    const indicators = [...document.querySelectorAll('.step-indicator')];

    const previousButton = document.getElementById('previous-button');
    const nextButton = document.getElementById('next-button');
    const submitButton = document.getElementById('submit-button');

    const progressBar = document.getElementById('progress-bar');
    const stepTitle = document.getElementById('step-title');
    const stepPercentage = document.getElementById('step-percentage');

    let currentStep = 0;

    function updateOtherField(questionId) {
        const selected = document.querySelector(
            `input[name="answers[${questionId}]"]:checked`
        );

        const otherField = document.querySelector(
            `[data-other-question="${questionId}"]`
        );

        if (!otherField) return;

        const isOther = selected?.dataset.optionCode === 'autre';

        otherField.classList.toggle('hidden', !isOther);

        const input = otherField.querySelector('input');

        if (input) {
            input.required = isOther;
        }
    }

    document.querySelectorAll('.question-block').forEach(block => {
        const questionId = block.dataset.questionId;

        block.querySelectorAll('input[type="radio"]').forEach(input => {
            input.addEventListener('change', () => {
                updateOtherField(questionId);
            });
        });

        updateOtherField(questionId);
    });

    function updateInterface() {
        steps.forEach((step, index) => {
            step.classList.toggle('hidden', index !== currentStep);
        });

        indicators.forEach((indicator, index) => {
            const circle = indicator.querySelector('.step-circle');

            circle.classList.toggle('bg-primary', index <= currentStep);
            circle.classList.toggle('text-white', index <= currentStep);
            circle.classList.toggle('bg-slate-100', index > currentStep);
            circle.classList.toggle('text-muted', index > currentStep);
        });

        const percentage = Math.round(
            ((currentStep + 1) / steps.length) * 100
        );

        progressBar.style.width = percentage + '%';
        stepTitle.textContent = `Étape ${currentStep + 1} sur ${steps.length}`;
        stepPercentage.textContent = percentage + ' %';

        previousButton.classList.toggle('hidden', currentStep === 0);
        nextButton.classList.toggle('hidden', currentStep === steps.length - 1);
        submitButton.classList.toggle('hidden', currentStep !== steps.length - 1);

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function validateCurrentStep() {
        const blocks = steps[currentStep].querySelectorAll('.question-block');

        for (const block of blocks) {
            if (block.dataset.required !== '1') continue;

            const radios = block.querySelectorAll('input[type="radio"]');
            const checkboxes = block.querySelectorAll('input[type="checkbox"]');

            if (radios.length && ![...radios].some(input => input.checked)) {
                alert('Veuillez répondre à toutes les questions obligatoires.');
                return false;
            }

            if (checkboxes.length && ![...checkboxes].some(input => input.checked)) {
                alert('Veuillez sélectionner au moins une réponse.');
                return false;
            }

            const otherInput = block.querySelector('.other-field:not(.hidden) input');

            if (otherInput && !otherInput.value.trim()) {
                alert('Veuillez préciser votre réponse « Autre ».');
                otherInput.focus();
                return false;
            }
        }

        return true;
    }

    nextButton.addEventListener('click', function () {
        if (!validateCurrentStep()) return;

        if (currentStep < steps.length - 1) {
            currentStep++;
            updateInterface();
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStep > 0) {
            currentStep--;
            updateInterface();
        }
    });

    document.querySelectorAll('.multiple-choice').forEach(input => {
        input.addEventListener('change', function () {
            const questionId = this.dataset.question;
            const checked = document.querySelectorAll(
                `.multiple-choice[data-question="${questionId}"]:checked`
            );

            const question = this.closest('.question-block');
            const maxSelections = Number(
                question.dataset.maxSelections || 0
            );

            if (maxSelections > 0 && checked.length > maxSelections) {
                this.checked = false;
                alert(`Vous pouvez sélectionner au maximum ${maxSelections} réponses.`);
            }
        });
    });

    // Permet de revenir automatiquement à la première section contenant une erreur.
    @if($errors->any())
        currentStep = 0;
        updateInterface();
    @endif

    updateInterface();
});
</script>
@endpush
