@extends('layouts.public')

@section('title', 'Questionnaire d’orientation')

@section('content')

<div class="min-h-[calc(100vh-80px)] bg-background px-4 py-5 sm:px-6 sm:py-7">

    <div class="mx-auto max-w-3xl">

        {{-- =========================================
            CARTE OBLIGATOIRE : RÉFÉRENCE DU DOSSIER
        ========================================== --}}

        <div
            id="reference-card"
            class="{{ $referenceCopied ? 'hidden' : '' }} mb-6 overflow-hidden rounded-2xl border border-primary/20 bg-white shadow-[0_10px_30px_rgba(23,33,43,0.07)]"
        >
            <div class="h-1.5 bg-primary"></div>

            <div class="p-5 sm:p-7">

                <div class="mb-5 flex items-start gap-3">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-primary-light text-primary-dark">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="25" height="25" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-extrabold tracking-tight text-text sm:text-xl">
                            Votre dossier a été créé !
                        </h2>

                        <p class="mt-1 text-sm leading-6 text-muted">
                            Avant de commencer votre orientation, prenez quelques secondes
                            pour conserver votre référence personnelle.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-background p-4 sm:p-5">

                    <p class="mb-3 text-center text-xs font-bold uppercase tracking-wider text-muted">
                        Votre référence de dossier
                    </p>

                    <div class="flex flex-col items-center gap-3 sm:flex-row sm:justify-center">

                        <div
                            id="beneficiary-reference"
                            class="break-all text-center text-xl font-extrabold tracking-wide text-primary-dark sm:text-2xl"
                        >
                            {{ $beneficiary->reference }}
                        </div>

                        <button
                            type="button"
                            id="copy-reference-button"
                            class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="14" height="14" x="8" y="8" rx="2"/>
                                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                            </svg>

                            <span id="copy-reference-label">
                                Copier ma référence
                            </span>
                        </button>

                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">

                    <div class="flex items-start gap-3">

                        <span class="mt-0.5 shrink-0 text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 16v-4"/>
                                <path d="M12 8h.01"/>
                            </svg>
                        </span>

                        <div class="text-sm leading-6 text-amber-900">

                            <p class="font-bold">
                                Important : ne perdez pas cette référence !
                            </p>

                            <p class="mt-1">
                                Elle vous permettra de retrouver votre dossier et de
                                reprendre votre parcours ultérieurement.
                                Enregistrez-la dans un endroit sûr, par exemple dans
                                vos notes ou vos messages personnels.
                            </p>

                        </div>

                    </div>

                </div>

                <div
                    id="copy-reference-message"
                    role="status"
                    aria-live="polite"
                    class="mt-4 hidden rounded-xl border px-4 py-3 text-sm leading-6"
                ></div>

                <div class="mt-5 border-t border-border pt-5">

                    <button
                        type="button"
                        id="continue-orientation-button"
                        disabled
                        class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3.5 text-sm font-bold text-white opacity-40 shadow-sm transition focus:outline-none"
                    >
                        Continuer vers l'orientation
                        <span aria-hidden="true">→</span>
                    </button>

                    <p class="mt-3 text-center text-xs leading-5 text-muted">
                        Vous devez d'abord copier votre référence pour accéder
                        au questionnaire d'orientation.
                    </p>

                </div>

            </div>
        </div>

        {{-- =========================================
            CONTENU DU PARCOURS D'ORIENTATION
        ========================================== --}}

        <div id="orientation-content" class="{{ $referenceCopied ? '' : 'hidden' }}">

            {{-- =========================================
                MESSAGES DE CONFIRMATION ET D'ERREUR
            ========================================== --}}

            @if (session('success'))
                <div class="mb-4 flex gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm leading-6 text-green-800">
                    <span class="shrink-0 font-bold">✓</span>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 flex gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-800">
                    <span class="shrink-0 font-bold">!</span>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-800">

                    <p class="mb-2 font-bold">
                        Veuillez corriger les erreurs suivantes :
                    </p>

                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            {{-- =========================================
                INTRODUCTION
            ========================================== --}}

            <div class="mb-5 text-center sm:mb-6">

                <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-text sm:text-3xl lg:text-4xl">
                    Faisons le point sur votre situation
                </h1>

                <p class="mx-auto mt-2 max-w-2xl text-sm leading-6 text-muted sm:text-base">
                    Répondez à quelques questions pour identifier le parcours
                    adapté à votre situation.
                </p>

            </div>

            {{-- =========================================
                CARTE DU QUESTIONNAIRE
            ========================================== --}}

            <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-[0_10px_30px_rgba(23,33,43,0.05)]">

                <div class="h-1 bg-primary"></div>

                <form id="orientation-form" class="space-y-5 p-4 sm:space-y-6 sm:p-6 lg:p-7" novalidate>

                    @csrf

                    {{-- =========================================
                        PROGRESSION
                    ========================================== --}}

                    <div class="rounded-xl border border-border bg-background p-3 sm:p-4">

                        <div class="mb-2 flex items-center justify-between gap-3">

                            <span id="step-counter" class="text-xs font-bold text-primary-dark sm:text-sm">
                                Étape 1 sur 1
                            </span>

                            <span id="step-percentage" class="text-xs font-semibold text-muted sm:text-sm">
                                100 %
                            </span>

                        </div>

                        <div
                            id="progress-container"
                            class="h-1.5 w-full overflow-hidden rounded-full bg-border"
                            role="progressbar"
                            aria-label="Progression du questionnaire"
                            aria-valuemin="1"
                            aria-valuemax="1"
                            aria-valuenow="1"
                        >
                            <div
                                id="progress-bar"
                                class="h-full rounded-full bg-primary transition-all duration-300"
                                style="width: 100%"
                            ></div>
                        </div>

                    </div>

                    {{-- =========================================
                        QUESTIONS DYNAMIQUES
                    ========================================== --}}

                    @foreach ($sections as $section)
                        @foreach ($section->questions as $question)

                            <section
                                data-panel="{{ $question->code }}"
                                class="space-y-4"
                                @if (!$loop->first || !$loop->parent->first) hidden @endif
                            >

                                {{-- TITRE DE LA QUESTION --}}

                                <div>

                                    <span class="mb-2 inline-flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-sm font-extrabold text-primary-dark">
                                        ?
                                    </span>

                                    <h2
                                        tabindex="-1"
                                        class="text-lg font-extrabold leading-snug tracking-tight text-text sm:text-xl"
                                    >
                                        {{ $question->label }}
                                    </h2>

                                    @if ($question->description)
                                        <p class="mt-2 text-sm leading-6 text-muted">
                                            {{ $question->description }}
                                        </p>
                                    @endif

                                </div>

                                {{-- OPTIONS DE RÉPONSE --}}

                                <div class="space-y-2.5">

                                    @foreach ($question->options as $option)

                                        <label
                                            class="group flex cursor-pointer items-start gap-3 rounded-xl border border-border bg-white p-3 transition duration-200 hover:border-primary hover:bg-background has-[:checked]:border-primary has-[:checked]:bg-primary-light has-[:checked]:shadow-sm sm:p-4"
                                        >

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->code }}]"
                                                value="{{ $option->code }}"
                                                class="mt-1 h-4 w-4 shrink-0 accent-primary focus:ring-primary"
                                                @checked(($previousAnswers[$question->code] ?? null) === $option->code)
                                            >

                                            <span class="text-sm font-medium leading-6 text-slate-700 transition group-hover:text-text">
                                                {{ $option->label }}
                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                            </section>

                        @endforeach
                    @endforeach

                    {{-- =========================================
                        MESSAGE DE VALIDATION
                    ========================================== --}}

                    <div
                        id="orientation-message"
                        role="alert"
                        aria-live="polite"
                        class="hidden rounded-xl border border-red-200 bg-red-50 p-3 text-sm leading-6 text-red-800"
                    ></div>

                    {{-- =========================================
                        NAVIGATION
                    ========================================== --}}

                    <div class="flex flex-col-reverse gap-3 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between">

                        <button
                            type="button"
                            id="previous-button"
                            class="hidden w-full items-center justify-center rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:border-primary hover:bg-background hover:text-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/10 sm:w-auto"
                        >
                            <span aria-hidden="true" class="mr-2">←</span>
                            Précédent
                        </button>

                        <button
                            type="button"
                            id="next-button"
                            class="ml-auto flex w-full items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20 sm:w-auto"
                        >
                            Suivant
                            <span aria-hidden="true" class="ml-2">→</span>
                        </button>

                        <button
                            type="submit"
                            id="submit-button"
                            class="ml-auto hidden w-full items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                        >
                            Déterminer mon parcours
                        </button>

                    </div>

                </form>

            </div>

            {{-- =========================================
                INFORMATIONS COMPLÉMENTAIRES
            ========================================== --}}

            <p class="mx-auto mt-3 max-w-xl text-center text-xs leading-5 text-slate-400">
                Vos réponses nous permettront de mieux comprendre votre situation
                et de vous orienter vers le parcours correspondant à vos besoins.
            </p>

        </div>

    </div>

</div>

{{-- =========================================
     JAVASCRIPT — LOGIQUE MÉTIER CONSERVÉE
========================================== --}}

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




<script>
document.addEventListener('DOMContentLoaded', () => {

    const referenceCard = document.getElementById('reference-card');
    const orientationContent = document.getElementById('orientation-content');

    // Si la référence a déjà été confirmée côté serveur,
    // le questionnaire est directement accessible.
    if (!referenceCard || referenceCard.classList.contains('hidden')) {
        return;
    }

    const reference = document
        .getElementById('beneficiary-reference')
        .textContent.trim();

    const copyButton = document.getElementById('copy-reference-button');
    const copyLabel = document.getElementById('copy-reference-label');
    const continueButton = document.getElementById('continue-orientation-button');
    const message = document.getElementById('copy-reference-message');

    let isCopied = false;
    let isConfirming = false;

    function showMessage(text, success = false) {

        message.textContent = text;

        message.className = success
            ? 'mt-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm leading-6 text-green-800'
            : 'mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-800';

    }

    function enableContinue() {

        isCopied = true;

        continueButton.disabled = false;

        continueButton.classList.remove(
            'cursor-not-allowed',
            'opacity-40'
        );

        continueButton.classList.add(
            'hover:bg-primary-dark',
            'focus:ring-4',
            'focus:ring-primary/20'
        );

    }

    copyButton.addEventListener('click', async () => {

        if (isCopied || isConfirming) {
            return;
        }

        try {

            if (!navigator.clipboard || !navigator.clipboard.writeText) {
                throw new Error(
                    'La copie automatique n’est pas disponible sur votre navigateur. Veuillez utiliser un navigateur compatible et une connexion sécurisée.'
                );
            }

            // Copie effective dans le presse-papiers.
            await navigator.clipboard.writeText(reference);

            isConfirming = true;

            copyButton.disabled = true;
            copyLabel.textContent = 'Vérification...';

            // Confirmation auprès du serveur Laravel.
            const response = await fetch(
                @json(route('beneficiary.orientation.reference.confirm')),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Impossible de confirmer la copie.'
                );
            }

            copyLabel.textContent = 'Référence copiée !';

            showMessage(
                'Votre référence a été copiée avec succès. Vous pouvez maintenant poursuivre votre parcours.',
                true
            );

            enableContinue();

        } catch (error) {

            showMessage(
                error.message || 'Une erreur est survenue pendant la copie.'
            );

            copyButton.disabled = false;
            copyLabel.textContent = 'Réessayer la copie';

        } finally {

            isConfirming = false;

        }

    });

    continueButton.addEventListener('click', () => {

        if (!isCopied) {
            return;
        }

        referenceCard.classList.add('hidden');
        orientationContent.classList.remove('hidden');

        // Positionner le bénéficiaire au début du questionnaire.
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });

});
</script>

@endsection
