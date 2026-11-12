
@extends('layouts.public')

@section('title', 'Diagnostic Primo-entrepreneur')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-4 sm:py-5">

    <p class="mb-1 text-xs font-bold uppercase tracking-wider text-primary-dark">
        DIAGNOSTIC ENTREPRENEURIAL
    </p>

    <h1 class="mb-2 text-2xl font-extrabold tracking-tight text-text sm:text-3xl">
        L’entrepreneur(e) et son profil
    </h1>

    <p class="mb-4 max-w-3xl text-sm leading-6 text-muted">
        Répondez aux questions en fonction de votre situation actuelle.
        Il n’y a pas de bonne ou de mauvaise réponse.
    </p>

    {{-- Résultat du diagnostic --}}

{{-- Pré-résultat du diagnostic --}}
@if (isset($primo_result) || session()->has('primo_result'))

    @php
        $result = $primo_result ?? session('primo_result');
    @endphp

<div class="mb-4 rounded-xl border border-primary/20 bg-primary-light p-4" role="status">

    <h2 class="text-lg font-extrabold text-primary-dark">
        {{ data_get($result, 'label') }}
    </h2>

    <p class="mt-1 text-sm text-text">
        Score obtenu :
        <strong>{{ data_get($result, 'score') }} / 112</strong>
    </p>

    @if (data_get($result, 'description'))
        <p class="mt-2 text-sm leading-5 text-muted">
            {{ data_get($result, 'description') }}
        </p>
    @endif

    <a
        href="{{ route('diagnostic.primo.results', ['result' => data_get($result, 'id')]) }}"
        class="mt-4 inline-flex items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark"
    >
        Consulter mes résultats
    </a>


</div>

    @elseif ($sections->isEmpty())
        <p class="rounded-lg border p-4">
            Les sections de ce questionnaire ne sont pas encore configurées.
        </p>

    @else

        {{-- Erreur de session --}}
        @if (session('error'))
            <p class="mb-4 rounded-lg border p-4 text-red-700" role="alert">
                {{ session('error') }}
            </p>
        @endif

        {{-- Erreurs de validation du serveur --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border p-4 text-red-700" role="alert">
                <p class="font-semibold">Veuillez vérifier vos réponses.</p>

                <ul class="mt-2 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            id="primo-form"
            method="POST"
            action="{{ route('diagnostic.primo.submit') }}"
        >
            @csrf

            <input
                type="hidden"
                name="questionnaire_session_id"
                value="{{ $questionnaireSession?->id }}"
            >

            {{-- Progression --}}
            <div id="primo-navigation" class="mb-4 rounded-xl border border-border bg-white p-3 shadow-sm" hidden>

                <div class="mb-2 flex items-center justify-between gap-3">

                    <span id="primo-step-label" class="text-xs font-bold text-text sm:text-sm">
                        Étape 1
                    </span>

                    <span id="primo-progress-label" class="text-xs font-semibold text-primary-dark sm:text-sm">
                        25 % terminé
                    </span>

                </div>

                <div
                    class="h-1.5 w-full overflow-hidden rounded-full bg-border"
                    role="progressbar"
                    aria-label="Progression du diagnostic"
                    aria-valuemin="1"
                    aria-valuemax="{{ $sections->count() }}"
                    aria-valuenow="1"
                    id="primo-progressbar"
                >
                    <div
                        id="primo-progress"
                        class="h-full rounded-full bg-primary transition-all duration-300"
                        style="width: 25%"
                    ></div>
                </div>

                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">

                    @foreach ($sections as $index => $section)

                        <div
                            data-step-indicator="{{ $index }}"
                            class="rounded-lg border border-border bg-white px-2.5 py-2 text-sm transition"
                        >
                            <span class="block text-xs text-muted">
                                Étape {{ $index + 1 }}
                            </span>

                            <span class="mt-0.5 block text-xs font-semibold leading-5 text-text">
                                {{ $section->title }}
                            </span>
                        </div>

                    @endforeach

                </div>

            </div>

            {{-- Étapes du questionnaire --}}
            @foreach ($sections as $index => $section)

                <section
                    data-primo-step="{{ $index }}"
                    aria-label="Étape {{ $index + 1 }} : {{ $section->title }}"
                    class="mb-4"
                >

                    {{-- EN-TÊTE DE L'ÉTAPE --}}
                    <div class="mb-3 border-b border-border pb-2">

                        <p class="mb-1 text-xs font-bold uppercase tracking-wider text-primary-dark">
                            ÉTAPE {{ $index + 1 }} / {{ $sections->count() }}
                        </p>

                        <h2 class="text-lg font-extrabold leading-snug text-text sm:text-xl">
                            {{ $section->title }}
                        </h2>

                        @if ($section->description)
                            <p class="mt-1 text-xs leading-5 text-muted sm:text-sm">
                                {{ $section->description }}
                            </p>
                        @endif

                    </div>

                    {{-- QUESTIONS ORGANISÉES EN DEUX COLONNES --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @foreach ($section->questions as $question)

                            <fieldset
                                class="h-full rounded-xl border border-border bg-white p-3 shadow-sm transition"
                                data-primo-question
                                data-required="{{ $question->is_required ? '1' : '0' }}"
                            >

                                <legend class="px-1 text-sm font-bold leading-5 text-text">
                                    {{ $question->label }}

                                    @if ($question->is_required)
                                        <span aria-hidden="true" class="text-red-600">*</span>
                                        <span class="sr-only">Question obligatoire</span>
                                    @endif
                                </legend>

                                @if ($question->description)
                                    <p class="mb-2 text-xs leading-5 text-muted">
                                        {{ $question->description }}
                                    </p>
                                @endif

                                {{-- OPTIONS ORGANISÉES EN DEUX COLONNES --}}
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                                    @foreach ($question->options as $option)

                                        <label class="flex cursor-pointer items-start gap-2 rounded-lg border border-border bg-white p-2 transition hover:border-primary hover:bg-background has-[:checked]:border-primary has-[:checked]:bg-primary-light">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="{{ $option->id }}"
                                                @checked(
                                                    (string) old("answers.{$question->id}", $previousAnswers[$question->id] ?? '') ===
                                                    (string) $option->id
                                                )
                                                class="mt-0.5 h-4 w-4 shrink-0 accent-primary"
                                            >

                                            <span class="text-xs font-medium leading-5 text-text">
                                                {{ $option->label }}
                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                                <p
                                    class="mt-2 text-xs text-red-700"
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

            {{-- Message de validation de l'étape --}}
            <p
                id="primo-step-error"
                class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700"
                role="alert"
                hidden
            >
                Veuillez répondre à toutes les questions obligatoires de cette étape.
            </p>

            {{-- Navigation entre les étapes --}}
            <div
                id="primo-controls"
                class="mt-4 flex flex-col gap-3 border-t border-border pt-3 sm:flex-row sm:items-center sm:justify-between"
                hidden
            >

                {{-- Bouton étape précédente --}}
                <button
                    id="primo-previous"
                    type="button"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-border bg-white px-4 py-2.5 text-sm font-bold text-text transition hover:border-primary hover:bg-primary-light sm:w-auto"
                >
                    ← Étape précédente
                </button>

                {{-- Boutons étape suivante / terminer --}}
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                    <button
                        id="primo-next"
                        type="button"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto"
                    >
                        Étape suivante →
                    </button>

                    <button
                        id="primo-submit"
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto"
                        hidden
                    >
                        Terminer le diagnostic
                    </button>

                </div>

            </div>

            {{-- Fonctionnement de secours si JavaScript est désactivé --}}
            <noscript>
                <div class="mt-4 border-t border-border pt-3">

                    <p class="mb-3 text-sm text-muted">
                        JavaScript est désactivé. Toutes les sections sont affichées
                        pour vous permettre de répondre au questionnaire.
                    </p>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto"
                    >
                        Terminer le diagnostic
                    </button>

                </div>
            </noscript>

            {{-- Enregistrer et quitter --}}
            <div class="mt-3 flex justify-center border-t border-border pt-3 sm:justify-end">

                <button
                    type="submit"
                    formaction="{{ route('diagnostic.primo.save-exit') }}"
                    formmethod="POST"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-primary bg-white px-5 py-2.5 text-sm font-bold text-primary-dark transition hover:bg-primary-light sm:w-auto"
                >
                    Enregistrer et quitter le diagnostic
                </button>

            </div>
        </form>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('primo-form');

    if (!form) {
        return;
    }

    const steps = Array.from(form.querySelectorAll('[data-primo-step]'));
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
    const indicators = Array.from(
        form.querySelectorAll('[data-step-indicator]')
    );

    if (steps.length === 0) {
        return;
    }

    let currentStep = 0;

function findFirstIncompleteStep() {
    for (let index = 0; index < steps.length; index++) {
        const requiredQuestions = steps[index].querySelectorAll(
            '[data-primo-question][data-required="1"]'
        );

        const allAnswered = Array.from(requiredQuestions).every(function (question) {
            return Array.from(
                question.querySelectorAll('input[type="radio"]')
            ).some(function (radio) {
                return radio.checked;
            });
        });

        if (!allAnswered) {
            return index;
        }
    }

    // Si toutes les sections sont complètes, afficher la dernière.
    return steps.length - 1;
}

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

    function validateCurrentStep() {
        clearErrors();

        let firstInvalidQuestion = null;

        const questions = steps[currentStep].querySelectorAll('[data-primo-question]');

        questions.forEach(function (question) {
            if (question.dataset.required !== '1') {
                return;
            }

            const radios = question.querySelectorAll('input[type="radio"]');

            if (radios.length === 0) {
                return;
            }

            const answered = Array.from(radios).some(function (radio) {
                return radio.checked;
            });

            if (!answered) {
                question.classList.add('border-red-400');

                const error = question.querySelector('[data-question-error]');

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

            const firstRadio = firstInvalidQuestion.querySelector('input[type="radio"]');

            if (firstRadio) {
                firstRadio.focus({ preventScroll: true });
            }

            return false;
        }

        return true;
    }

    function showStep(index) {
        currentStep = index;

        steps.forEach(function (step, stepIndex) {
            step.hidden = stepIndex !== currentStep;
        });

        const total = steps.length;
        const percent = Math.round(((currentStep + 1) / total) * 100);

        stepLabel.textContent = 'Étape ' + (currentStep + 1) + ' sur ' + total;
        progressLabel.textContent = percent + ' % terminé';
        progress.style.width = percent + '%';

        progressbar.setAttribute('aria-valuemax', total);
        progressbar.setAttribute('aria-valuenow', currentStep + 1);

        previousButton.hidden = currentStep === 0;
        nextButton.hidden = currentStep === total - 1;
        submitButton.hidden = currentStep !== total - 1;

        indicators.forEach(function (indicator, indicatorIndex) {
    indicator.classList.remove(
        'border-primary',
        'bg-primary',
        'text-white',
        'border-border',
        'bg-white',
        'text-muted'
    );

    if (indicatorIndex === currentStep) {
        indicator.classList.add(
            'border-primary',
            'bg-primary',
            'text-white'
        );

        indicator.setAttribute('aria-current', 'step');
    } else {
        indicator.classList.add(
            'border-border',
            'bg-white',
            'text-muted'
        );

        indicator.removeAttribute('aria-current');
    }
});

        clearErrors();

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

    // Les sections ne sont masquées qu'après l'initialisation du script.
    navigation.hidden = false;
    controls.hidden = false;

    // Les réponses restent dans le même formulaire lors des changements d'étape.
    showStep(findFirstIncompleteStep());

    nextButton.addEventListener('click', function () {
        if (!validateCurrentStep()) {
            return;
        }

        if (currentStep < steps.length - 1) {
            showStep(currentStep + 1);
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStep > 0) {
            showStep(currentStep - 1);
        }
    });

    form.addEventListener('change', function (event) {
        if (event.target.matches('input[type="radio"]')) {
            const question = event.target.closest('[data-primo-question]');

            if (question) {
                question.classList.remove('border-red-400');

                const error = question.querySelector('[data-question-error]');

                if (error) {
                    error.hidden = true;
                }
            }

            const currentQuestions = steps[currentStep].querySelectorAll(
                '[data-primo-question][data-required="1"]'
            );

            const allAnswered = Array.from(currentQuestions).every(function (item) {
                return Array.from(
                    item.querySelectorAll('input[type="radio"]')
                ).some(function (radio) {
                    return radio.checked;
                });
            });

            if (allAnswered) {
                stepError.hidden = true;
            }
        }
    });


form.addEventListener('submit', function (event) {
    const submitter = event.submitter;

    // L'enregistrement et la sortie autorisent les réponses partielles.
    if (
        submitter &&
        submitter.formAction === submitter.formAction &&
        submitter.getAttribute('formaction')
    ) {
        return;
    }

    // La soumission finale exige toutes les réponses obligatoires.
    for (let index = 0; index < steps.length; index++) {
        const requiredQuestions = steps[index].querySelectorAll(
            '[data-primo-question][data-required="1"]'
        );

        const allAnswered = Array.from(requiredQuestions).every(function (question) {
            return Array.from(
                question.querySelectorAll('input[type="radio"]')
            ).some(function (radio) {
                return radio.checked;
            });
        });

        if (!allAnswered) {
            event.preventDefault();
            showStep(index);
            validateCurrentStep();
            return;
        }
    }
});

});
</script>
@endsection
