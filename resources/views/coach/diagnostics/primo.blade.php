
@extends('layouts.coach')

@section('title', 'Diagnostic Primo-entrepreneur')

@section('content')

<div class="mx-auto max-w-5xl space-y-5 px-1">

    {{-- EN-TÊTE --}}
    <div>
        <a
            href="{{ route('coach.diagnostics.primo.show', ['beneficiary' => $beneficiary->id]) }}"
            class="text-xs font-semibold text-slate-500 hover:text-[#008EC4]"
        >
            Diagnostic Primo-entrepreneur
        </a>

        <p class="mt-3 text-xs font-bold uppercase tracking-wider text-[#008EC4]">
            Diagnostic entrepreneurial
        </p>

        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#17212B] sm:text-3xl">
            L’entrepreneur(e) et son profil
        </h1>

        <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-500">
            Évaluez le profil entrepreneurial du bénéficiaire à partir de sa situation actuelle.
            Il n’y a pas de bonne ou de mauvaise réponse.
        </p>
    </div>

    {{-- BÉNÉFICIAIRE --}}
    <div class="rounded-xl border border-[#E5EDF2] bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
            Bénéficiaire évalué
        </p>

        <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-[#17212B]">
                    {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Référence : {{ $beneficiary->reference }}
                </p>
            </div>

            <span class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-bold text-[#008EC4]">
                Diagnostic Coach
            </span>
        </div>
    </div>

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="rounded-lg border border-sky-200 bg-sky-50 p-3 text-sm text-sky-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
            <p class="font-bold">Veuillez vérifier vos réponses.</p>

            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($sections->isEmpty())

        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            Les sections de ce questionnaire ne sont pas encore configurées.
        </div>

    @else

        <form
            id="primo-form"
            method="POST"
            action="{{ route('coach.diagnostics.primo.submit', ['beneficiary' => $beneficiary->id]) }}"
        >
            @csrf

            <input
                type="hidden"
                name="questionnaire_session_id"
                value="{{ $questionnaireSession->id }}"
            >

            {{-- PROGRESSION ET NAVIGATION --}}
            <div
                id="primo-navigation"
                class="mb-4 rounded-xl border border-[#E5EDF2] bg-white p-4 shadow-sm"
                hidden
            >

                <div class="mb-2 flex items-center justify-between gap-3">

                    <span id="primo-step-label" class="text-xs font-bold text-[#17212B] sm:text-sm">
                        Étape 1
                    </span>

                    <span id="primo-progress-label" class="text-xs font-semibold text-[#008EC4]">
                        25 % terminé
                    </span>

                </div>

                <div
                    class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100"
                    role="progressbar"
                    aria-label="Progression du diagnostic"
                    aria-valuemin="1"
                    aria-valuemax="{{ $sections->count() }}"
                    aria-valuenow="1"
                    id="primo-progressbar"
                >
                    <div
                        id="primo-progress"
                        class="h-full rounded-full bg-[#00A8E8] transition-all duration-300"
                        style="width: 25%"
                    ></div>
                </div>

                {{-- INDICATEURS DES ÉTAPES --}}
                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">

                    @foreach($sections as $index => $section)

                        <button
                            type="button"
                            data-step-indicator="{{ $index }}"
                            class="rounded-lg border border-[#E5EDF2] bg-white px-2.5 py-2 text-left transition"
                        >
                            <span class="block text-xs text-slate-400">
                                Étape {{ $index + 1 }}
                            </span>

                            <span class="mt-0.5 block text-xs font-semibold leading-5 text-[#17212B]">
                                {{ $section->title }}
                            </span>

                        </button>

                    @endforeach

                </div>

            </div>

            {{-- SECTIONS DU QUESTIONNAIRE --}}
            @foreach($sections as $index => $section)

                <section
                    data-primo-step="{{ $index }}"
                    aria-label="Étape {{ $index + 1 }} : {{ $section->title }}"
                    class="mb-4"
                >

                    {{-- EN-TÊTE DE L'ÉTAPE --}}
                    <div class="mb-3 border-b border-[#E5EDF2] pb-3">

                        <p class="mb-1 text-xs font-bold uppercase tracking-wider text-[#008EC4]">
                            Étape {{ $index + 1 }} / {{ $sections->count() }}
                        </p>

                        <h2
                            class="text-lg font-extrabold leading-snug text-[#17212B] sm:text-xl"
                        >
                            {{ $section->title }}
                        </h2>

                        @if($section->description)
                            <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm">
                                {{ $section->description }}
                            </p>
                        @endif

                    </div>

                    {{-- QUESTIONS --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @foreach($section->questions as $question)

                            @php
                                $selectedOptionId = old(
                                    "answers.{$question->id}",
                                    $previousAnswers[$question->id] ?? ''
                                );

                                $otherText = old(
                                    "other_text.{$question->id}",
                                    $previousOtherTexts[$question->id] ?? ''
                                );

                                $questionHasOther = $question->options->contains(
                                    function ($option) {
                                        $code = \Illuminate\Support\Str::lower(
                                            \Illuminate\Support\Str::ascii(
                                                trim((string) $option->code)
                                            )
                                        );

                                        $label = \Illuminate\Support\Str::lower(
                                            \Illuminate\Support\Str::ascii(
                                                trim((string) $option->label)
                                            )
                                        );

                                        return in_array($code, ['autre', 'other'], true)
                                            || in_array($label, ['autre', 'other'], true);
                                    }
                                );
                            @endphp

                            <fieldset
                                class="h-full rounded-xl border border-[#E5EDF2] bg-white p-3 shadow-sm transition"
                                data-primo-question
                                data-required="{{ $question->is_required ? '1' : '0' }}"
                            >

                                <legend class="px-1 text-sm font-bold leading-5 text-[#17212B]">

                                    {{ $question->label }}

                                    @if($question->is_required)
                                        <span aria-hidden="true" class="text-red-500">*</span>
                                        <span class="sr-only">Question obligatoire</span>
                                    @endif

                                </legend>

                                @if($question->description)
                                    <p class="mb-2 text-xs leading-5 text-slate-500">
                                        {{ $question->description }}
                                    </p>
                                @endif

                                {{-- OPTIONS --}}
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                                    @foreach($question->options as $option)

                                        @php
                                            $optionCode = \Illuminate\Support\Str::lower(
                                                \Illuminate\Support\Str::ascii(
                                                    trim((string) $option->code)
                                                )
                                            );

                                            $optionLabel = \Illuminate\Support\Str::lower(
                                                \Illuminate\Support\Str::ascii(
                                                    trim((string) $option->label)
                                                )
                                            );

                                            $optionIsOther = in_array(
                                                $optionCode,
                                                ['autre', 'other'],
                                                true
                                            ) || in_array(
                                                $optionLabel,
                                                ['autre', 'other'],
                                                true
                                            );

                                            $isSelected = (string) $selectedOptionId
                                                === (string) $option->id;
                                        @endphp

                                        <label class="flex cursor-pointer items-start gap-2 rounded-lg border border-[#E5EDF2] bg-white p-2 transition hover:border-[#00A8E8] hover:bg-[#F8FBFD] has-[:checked]:border-[#00A8E8] has-[:checked]:bg-sky-50">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="{{ $option->id }}"
                                                data-question-id="{{ $question->id }}"
                                                data-is-other="{{ $optionIsOther ? '1' : '0' }}"
                                                @checked($isSelected)
                                                class="mt-0.5 h-4 w-4 shrink-0 accent-[#00A8E8]"
                                            >

                                            <span class="text-xs font-medium leading-5 text-[#17212B]">
                                                {{ $option->label }}
                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                                {{-- PRÉCISION AUTRE --}}
                                @if($questionHasOther)

                                    @php
                                        $selectedOptionIsOther = $question->options->contains(
                                            function ($option) use ($selectedOptionId) {

                                                $code = \Illuminate\Support\Str::lower(
                                                    \Illuminate\Support\Str::ascii(
                                                        trim((string) $option->code)
                                                    )
                                                );

                                                $label = \Illuminate\Support\Str::lower(
                                                    \Illuminate\Support\Str::ascii(
                                                        trim((string) $option->label)
                                                    )
                                                );

                                                $isOther = in_array($code, ['autre', 'other'], true)
                                                    || in_array($label, ['autre', 'other'], true);

                                                return $isOther
                                                    && (string) $option->id === (string) $selectedOptionId;
                                            }
                                        );
                                    @endphp

                                    <div
                                        class="primo-other-field mt-3 {{ $selectedOptionIsOther ? '' : 'hidden' }}"
                                        data-question-id="{{ $question->id }}"
                                    >

                                        <label
                                            for="other-text-{{ $question->id }}"
                                            class="mb-1.5 block text-xs font-semibold text-slate-600"
                                        >
                                            Précisez votre réponse (facultatif)
                                        </label>

                                        <textarea
                                            id="other-text-{{ $question->id }}"
                                            name="other_text[{{ $question->id }}]"
                                            rows="2"
                                            maxlength="2000"
                                            placeholder="Ajoutez une précision..."
                                            class="w-full rounded-lg border border-[#E5EDF2] bg-[#F8FBFD] px-3 py-2 text-sm text-[#17212B] outline-none transition placeholder:text-slate-400 focus:border-[#00A8E8] focus:ring-2 focus:ring-sky-100"
                                        >{{ $otherText }}</textarea>

                                    </div>

                                @endif

                                <p
                                    class="mt-2 text-xs font-medium text-red-600"
                                    data-question-error
                                    hidden
                                >
                                    Veuillez sélectionner une réponse.
                                </p>

                            </fieldset>

                        @endforeach

                    </div>

                </section>

            @endforeach

            {{-- MESSAGE DE VALIDATION --}}
            <p
                id="primo-step-error"
                class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
                role="alert"
                hidden
            >
                Veuillez répondre à toutes les questions obligatoires de cette étape.
            </p>

            {{-- COMMANDES DE NAVIGATION --}}
            <div
                id="primo-controls"
                class="mt-4 flex flex-col gap-3 border-t border-[#E5EDF2] pt-4 sm:flex-row sm:items-center sm:justify-between"
                hidden
            >

                <button
                    id="primo-previous"
                    type="button"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-[#E5EDF2] bg-white px-4 py-2.5 text-sm font-bold text-[#17212B] transition hover:border-[#00A8E8] hover:bg-sky-50 sm:w-auto"
                >
                    ← Étape précédente
                </button>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                    <button
                        id="primo-next"
                        type="button"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-[#00A8E8] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#008EC4] sm:w-auto"
                    >
                        Étape suivante →
                    </button>

                    <button
                        id="primo-submit"
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-[#00A8E8] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#008EC4] sm:w-auto"
                        hidden
                    >
                        Terminer le diagnostic
                    </button>

                </div>

            </div>

            {{-- ENREGISTRER ET QUITTER --}}
            <div class="mt-4 flex flex-col gap-3 border-t border-[#E5EDF2] pt-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs leading-5 text-slate-500">
                    Vous pouvez enregistrer les réponses et reprendre l'évaluation ultérieurement.
                </p>

                <button
                    type="submit"
                    formaction="{{ route('coach.diagnostics.primo.save-exit', ['beneficiary' => $beneficiary->id]) }}"
                    formmethod="POST"
                    formnovalidate
                    name="save_and_exit"
                    value="1"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-[#00A8E8] bg-white px-5 py-2.5 text-sm font-bold text-[#008EC4] transition hover:bg-sky-50 sm:w-auto"
                >
                    Enregistrer et quitter
                </button>

            </div>

            {{-- SECOURS SANS JAVASCRIPT --}}
            <noscript>
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                    JavaScript est désactivé. Toutes les sections sont affichées.
                    Vous pouvez répondre aux questions puis enregistrer ou soumettre le formulaire.
                </div>

                <button
                    type="submit"
                    class="mt-3 rounded-xl bg-[#00A8E8] px-5 py-3 text-sm font-bold text-white"
                >
                    Terminer le diagnostic
                </button>
            </noscript>

        </form>

    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('primo-form');

    if (!form) {
        return;
    }

    const steps = Array.from(
        form.querySelectorAll('[data-primo-step]')
    );

    const indicators = Array.from(
        form.querySelectorAll('[data-step-indicator]')
    );

    const navigation = document.getElementById('primo-navigation');
    const controls = document.getElementById('primo-controls');

    const previousButton = document.getElementById('primo-previous');
    const nextButton = document.getElementById('primo-next');
    const submitButton = document.getElementById('primo-submit');

    const stepLabel = document.getElementById('primo-step-label');
    const progressLabel = document.getElementById('primo-progress-label');
    const progress = document.getElementById('primo-progress');
    const progressbar = document.getElementById('primo-progressbar');

    const stepError = document.getElementById('primo-step-error');

    if (steps.length === 0) {
        return;
    }

    let currentStep = 0;

    /*
     * Vérifie si une question possède une réponse.
     */
    function isAnswered(question) {

        return Array.from(
            question.querySelectorAll('input[type="radio"]')
        ).some(function (radio) {
            return radio.checked;
        });

    }

    /*
     * Recherche la première étape incomplète.
     * Si toutes les étapes sont complètes, afficher la dernière.
     */
    function findFirstIncompleteStep() {

        for (let index = 0; index < steps.length; index++) {

            const requiredQuestions = Array.from(
                steps[index].querySelectorAll(
                    '[data-primo-question][data-required="1"]'
                )
            );

            const allAnswered = requiredQuestions.every(isAnswered);

            if (!allAnswered) {
                return index;
            }

        }

        return steps.length - 1;
    }

    /*
     * Efface les erreurs de validation.
     */
    function clearErrors() {

        stepError.hidden = true;

        steps.forEach(function (step) {

            step.querySelectorAll('[data-question-error]').forEach(function (error) {
                error.hidden = true;
            });

            step.querySelectorAll('[data-primo-question]').forEach(function (question) {
                question.classList.remove('border-red-400');
            });

        });

    }

    /*
     * Valide une étape.
     */
    function validateStep(index) {

        clearErrors();

        const questions = steps[index].querySelectorAll(
            '[data-primo-question]'
        );

        let firstInvalidQuestion = null;

        questions.forEach(function (question) {

            if (question.dataset.required !== '1') {
                return;
            }

            if (!isAnswered(question)) {

                question.classList.add('border-red-400');

                const error = question.querySelector(
                    '[data-question-error]'
                );

                if (error) {
                    error.hidden = false;
                }

                if (!firstInvalidQuestion) {
                    firstInvalidQuestion = question;
                }

            }

        });

        if (firstInvalidQuestion) {

            stepError.hidden = false;

            firstInvalidQuestion.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            const firstRadio = firstInvalidQuestion.querySelector(
                'input[type="radio"]'
            );

            if (firstRadio) {
                firstRadio.focus({ preventScroll: true });
            }

            return false;
        }

        return true;

    }

    /*
     * Valide toutes les étapes.
     */
    function validateAllSteps() {

        for (let index = 0; index < steps.length; index++) {

            if (!validateStep(index)) {
                showStep(index);
                return false;
            }

        }

        return true;

    }

    /*
     * Affiche une étape.
     */
    function showStep(index) {

        currentStep = index;

        steps.forEach(function (step, stepIndex) {
            step.hidden = stepIndex !== currentStep;
        });

        const total = steps.length;

        const percentage = Math.round(
            ((currentStep + 1) / total) * 100
        );

        stepLabel.textContent =
            'Étape ' + (currentStep + 1) + ' sur ' + total;

        progressLabel.textContent = percentage + ' % terminé';

        progress.style.width = percentage + '%';

        progressbar.setAttribute('aria-valuemax', total);
        progressbar.setAttribute('aria-valuenow', currentStep + 1);

        previousButton.hidden = currentStep === 0;
        nextButton.hidden = currentStep === total - 1;
        submitButton.hidden = currentStep !== total - 1;

        /*
         * Mise en évidence de l'étape active.
         */
        indicators.forEach(function (indicator, indicatorIndex) {

            const active = indicatorIndex === currentStep;

            indicator.classList.toggle('border-[#00A8E8]', active);
            indicator.classList.toggle('bg-sky-50', active);
            indicator.classList.toggle('border-[#E5EDF2]', !active);

            indicator.setAttribute(
                'aria-current',
                active ? 'step' : 'false'
            );

        });

        clearErrors();

        /*
         * Focus sur le titre de l'étape.
         */
        const heading = steps[currentStep].querySelector('h2');

        if (heading) {
            heading.setAttribute('tabindex', '-1');
            heading.focus({ preventScroll: true });
        }

        form.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

    }

    /*
     * Navigation par les indicateurs.
     */
    indicators.forEach(function (indicator) {

        indicator.addEventListener('click', function () {

            const target = Number(this.dataset.stepIndicator);

            if (target > currentStep) {

                for (let index = currentStep; index < target; index++) {

                    if (!validateStep(index)) {
                        return;
                    }

                }

            }

            showStep(target);

        });

    });

    /*
     * Étape suivante.
     */
    nextButton.addEventListener('click', function () {

        if (!validateStep(currentStep)) {
            return;
        }

        if (currentStep < steps.length - 1) {
            showStep(currentStep + 1);
        }

    });

    /*
     * Étape précédente.
     */
    previousButton.addEventListener('click', function () {

        if (currentStep > 0) {
            showStep(currentStep - 1);
        }

    });

    /*
     * Gestion des options Autre.
     */
    form.querySelectorAll('input[type="radio"]').forEach(function (radio) {

        radio.addEventListener('change', function () {

            const questionId = this.dataset.questionId;

            const otherField = form.querySelector(
                '.primo-other-field[data-question-id="' + questionId + '"]'
            );

            if (otherField) {

                const showOther = this.dataset.isOther === '1';

                otherField.classList.toggle('hidden', !showOther);

                if (!showOther) {

                    const textarea = otherField.querySelector('textarea');

                    if (textarea) {
                        textarea.value = '';
                    }

                }

            }

            const question = this.closest('[data-primo-question]');

            if (question) {

                question.classList.remove('border-red-400');

                const error = question.querySelector(
                    '[data-question-error]'
                );

                if (error) {
                    error.hidden = true;
                }

            }

            const requiredQuestions = Array.from(
                steps[currentStep].querySelectorAll(
                    '[data-primo-question][data-required="1"]'
                )
            );

            if (requiredQuestions.every(isAnswered)) {
                stepError.hidden = true;
            }

        });

    });

    /*
     * Soumission du formulaire.
     */
    form.addEventListener('submit', function (event) {

        const submitter = event.submitter;

        /*
         * L'enregistrement et la sortie autorisent
         * les réponses partielles.
         */
        const isSaveAndExit = submitter
            && submitter.name === 'save_and_exit';

        if (isSaveAndExit) {
            return;
        }

        /*
         * La validation définitive exige toutes les réponses obligatoires.
         */
        if (!validateAllSteps()) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;

        submitButton.classList.add(
            'opacity-60',
            'cursor-not-allowed'
        );

        submitButton.textContent = 'Validation en cours...';

    });

    /*
     * INITIALISATION
     */
    navigation.hidden = false;
    controls.hidden = false;

    showStep(findFirstIncompleteStep());

});
</script>
@endpush
