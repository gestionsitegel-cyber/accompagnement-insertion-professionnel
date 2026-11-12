@extends('layouts.public')

@section('title', 'Questionnaire d’orientation')

@section('content')

{{-- Messages de confirmation et d'erreur --}}
@if (session('success'))
    <div class="max-w-2xl mx-auto px-4 pt-24 relative z-10">
        <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="max-w-2xl mx-auto px-4 pt-24 relative z-10">
        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="max-w-2xl mx-auto px-4 pt-24 relative z-10">
        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="mb-2 font-semibold">
                Veuillez corriger les erreurs suivantes :
            </p>

            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="max-w-2xl mx-auto px-4 py-10">

    <div class="mb-8">
        <p class="text-sm font-semibold text-indigo-600 mb-2">
            Votre parcours
        </p>

        <h1 class="text-3xl font-bold text-gray-900">
            Faisons le point sur votre situation
        </h1>

        <p class="text-gray-600 mt-3">
            Répondez à quelques questions pour identifier le parcours
            adapté à votre situation.
        </p>
    </div>

    <div class="mb-8">
        <div class="flex justify-between text-sm text-gray-600 mb-2">
            <span id="step-counter">Étape 1 sur 1</span>
            <span id="step-percentage">100 %</span>
        </div>

        <div
            id="progress-container"
            class="w-full bg-gray-200 rounded-full h-2"
            role="progressbar"
            aria-label="Progression du questionnaire"
            aria-valuemin="1"
            aria-valuemax="1"
            aria-valuenow="1"
        >
            <div
                id="progress-bar"
                class="bg-indigo-600 h-2 rounded-full transition-all duration-300"
                style="width: 100%"
            ></div>
        </div>
    </div>

    <form id="orientation-form" class="space-y-8" novalidate>
        @csrf

        @foreach ($sections as $section)
            @foreach ($section->questions as $question)
                <section
                    data-panel="{{ $question->code }}"
                    class="space-y-5"
                    @if (!$loop->first || !$loop->parent->first) hidden @endif
                >
                    <div>
                        <h2
                            tabindex="-1"
                            class="text-xl font-semibold text-gray-900"
                        >
                            {{ $question->label }}
                        </h2>

                        @if ($question->description)
                            <p class="mt-2 text-gray-600">
                                {{ $question->description }}
                            </p>
                        @endif
                    </div>

                    <div class="space-y-3">
                        @foreach ($question->options as $option)
                            <label
                                class="flex items-start gap-3 rounded-lg border border-gray-200 p-4 cursor-pointer hover:border-indigo-400"
                            >
                                <input
                                    type="radio"
                                    name="answers[{{ $question->code }}]"
                                    value="{{ $option->code }}"
                                    class="mt-1 text-indigo-600 focus:ring-indigo-500"
                                    @checked(($previousAnswers[$question->code] ?? null) === $option->code)
                                >

                                <span class="text-gray-800">
                                    {{ $option->label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @endforeach

        <div
            id="orientation-message"
            role="alert"
            aria-live="polite"
            class="hidden rounded-lg bg-red-50 border border-red-200 text-red-700 p-4"
        ></div>

        <div class="flex items-center justify-between gap-4 pt-4">
            <button
                type="button"
                id="previous-button"
                class="hidden rounded-lg border border-gray-300 px-5 py-3 text-gray-700 hover:bg-gray-50"
            >
                Précédent
            </button>

            <button
                type="button"
                id="next-button"
                class="ml-auto rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700"
            >
                Suivant
            </button>

            <button
                type="submit"
                id="submit-button"
                class="hidden ml-auto rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700"
            >
                Déterminer mon parcours
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('orientation-form');

    const panels = [...form.querySelectorAll('[data-panel]')];
    const panelCodes = panels.map(panel => panel.dataset.panel);

    const previousButton = document.getElementById('previous-button');
    const nextButton = document.getElementById('next-button');
    const submitButton = document.getElementById('submit-button');

    const message = document.getElementById('orientation-message');
    const stepCounter = document.getElementById('step-counter');
    const stepPercentage = document.getElementById('step-percentage');
    const progressBar = document.getElementById('progress-bar');
    const progressContainer = document.getElementById('progress-container');

    const SITUATION = 'ORI_SITUATION';
    const STAGE = 'ORI_PROJECT_STAGE';
    const DURATION = 'ORI_ACTIVITY_DURATION';

    let currentPanel = panelCodes[0] ?? null;
    let isSubmitting = false;

    function selectedValue(questionCode) {
        return form.querySelector(
            `input[name="answers[${questionCode}]"]:checked`
        )?.value ?? '';
    }

    function clearAnswer(questionCode) {
        form.querySelectorAll(
            `input[name="answers[${questionCode}]"]`
        ).forEach(input => {
            input.checked = false;
        });
    }

    function hideMessage() {
        message.textContent = '';
        message.classList.add('hidden');
    }

    function showMessage(text) {
        message.textContent = text;
        message.classList.remove('hidden');
        message.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    /*
     * On conserve les règles d'orientation actuelles.
     * Seules les questions et les options proviennent de la base.
     */
    function getPath() {
        const situation = selectedValue(SITUATION);
        const stage = selectedValue(STAGE);

        if (situation === 'emploi_formation') {
            return [SITUATION];
        }

        if (situation === 'creation') {
            if (stage === 'entreprise_creee') {
                return [SITUATION, STAGE, DURATION];
            }

            return [SITUATION, STAGE];
        }

        if (situation === 'entreprise_activite') {
            return [SITUATION, DURATION];
        }

        return [SITUATION];
    }

    function render() {
        const path = getPath();

        if (!path.includes(currentPanel)) {
            currentPanel = path[path.length - 1];
        }

        panels.forEach(panel => {
            panel.hidden = panel.dataset.panel !== currentPanel;
        });

        const index = path.indexOf(currentPanel);
        const isFirst = index === 0;
        const isLast = index === path.length - 1;
        const total = path.length;

        previousButton.classList.toggle('hidden', isFirst);
        nextButton.classList.toggle('hidden', isLast);
        submitButton.classList.toggle('hidden', !isLast);

        stepCounter.textContent = `Étape ${index + 1} sur ${total}`;

        const percentage = Math.round(((index + 1) / total) * 100);
        stepPercentage.textContent = `${percentage} %`;
        progressBar.style.width = `${percentage}%`;

        progressContainer.setAttribute('aria-valuemax', total);
        progressContainer.setAttribute('aria-valuenow', index + 1);

        hideMessage();
    }

    function validateCurrentPanel() {
        const questionCode = currentPanel;

        if (!questionCode || !selectedValue(questionCode)) {
            showMessage('Veuillez sélectionner une réponse pour continuer.');
            return false;
        }

        return true;
    }

    function goToPanel(questionCode) {
        if (!panelCodes.includes(questionCode)) {
            return;
        }

        currentPanel = questionCode;
        render();

        form.querySelector(
            `[data-panel="${questionCode}"] h2`
        )?.focus({ preventScroll: true });

        window.scrollTo({
            top: form.getBoundingClientRect().top + window.scrollY - 24,
            behavior: 'smooth'
        });
    }

    form.querySelectorAll(`input[name="answers[${SITUATION}]"]`)
        .forEach(input => {
            input.addEventListener('change', () => {
                clearAnswer(STAGE);
                clearAnswer(DURATION);
                currentPanel = SITUATION;
                render();
            });
        });

    form.querySelectorAll(`input[name="answers[${STAGE}]"]`)
        .forEach(input => {
            input.addEventListener('change', () => {
                clearAnswer(DURATION);
                render();
            });
        });

    nextButton.addEventListener('click', () => {
        hideMessage();

        if (!validateCurrentPanel()) {
            return;
        }

        const path = getPath();
        const index = path.indexOf(currentPanel);

        if (index < path.length - 1) {
            goToPanel(path[index + 1]);
        }
    });

    previousButton.addEventListener('click', () => {
        const path = getPath();
        const index = path.indexOf(currentPanel);

        if (index > 0) {
            goToPanel(path[index - 1]);
        }
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        hideMessage();

        if (isSubmitting || !validateCurrentPanel()) {
            return;
        }

        const path = getPath();

        for (const questionCode of path) {
            if (!selectedValue(questionCode)) {
                goToPanel(questionCode);
                showMessage(
                    'Veuillez répondre à cette question avant de continuer.'
                );
                return;
            }
        }

        isSubmitting = true;
        submitButton.disabled = true;
        submitButton.textContent = 'Détermination du parcours...';

        try {
            const response = await fetch(
                @json(route('beneficiary.orientation.store')),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value
                    },
                    body: new FormData(form)
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                const errors = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : data.message;

                throw new Error(
                    errors || 'Impossible de déterminer votre parcours.'
                );
            }

            window.location.href = data.redirect || @json(url('/'));

        } catch (error) {
            showMessage(
                error.message || 'Une erreur est survenue. Veuillez réessayer.'
            );
        } finally {
            isSubmitting = false;
            submitButton.disabled = false;
            submitButton.textContent = 'Déterminer mon parcours';
        }
    });

    render();
});
</script>
@endsection

