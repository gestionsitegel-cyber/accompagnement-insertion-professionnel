@extends('layouts.public')

@section('title', 'Informations du bénéficiaire')

@section('content')

{{-- =========================================
     INFORMATIONS DU BÉNÉFICIAIRE
     IDENTITÉ VISUELLE GEL SUD BÉNIN
========================================= --}}

<section class="relative isolate min-h-[calc(100vh-80px)] overflow-hidden bg-background px-4 py-5 sm:px-6 sm:py-7">

    {{-- Décorations --}}
    <div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-80 w-80 rounded-full bg-primary-light/60 blur-3xl"></div>

    <div class="pointer-events-none absolute -bottom-32 -left-32 -z-10 h-80 w-80 rounded-full bg-primary-light/40 blur-3xl"></div>

    <div class="mx-auto max-w-3xl">

        {{-- =========================================
             INTRODUCTION
        ========================================== --}}

        <div class="mb-5 text-center">

            <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary-dark">
                Votre accompagnement commence ici
            </p>

            <h1 class="mt-2 text-2xl font-extrabold leading-tight tracking-tight text-text sm:text-3xl lg:text-4xl">
                Commençons votre parcours
            </h1>

            <p class="mx-auto mt-2 max-w-2xl text-sm leading-6 text-muted sm:text-base">
                Quelques informations nous permettront de créer votre dossier
                et de vous orienter vers l’accompagnement adapté à vos besoins.
            </p>

        </div>

        {{-- =========================================
             FORMULAIRE
        ========================================== --}}

        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-md">

            <div class="h-1 w-full bg-primary"></div>

            <form
                id="beneficiary-information-form"
                class="space-y-5 p-4 sm:p-6 lg:p-7"
                novalidate
            >
                @csrf

                {{-- =========================================
                     PROGRESSION
                ========================================== --}}

                <div class="rounded-xl border border-border bg-background p-3 sm:p-4">

                    <div class="mb-2 flex items-center justify-between gap-3">

                        <span id="step-counter" class="text-xs font-bold text-primary-dark sm:text-sm">
                            Étape 1 sur 3
                        </span>

                        <span id="step-percentage" class="text-xs font-semibold text-muted sm:text-sm">
                            33 %
                        </span>

                    </div>

                    <div
                        class="h-1.5 overflow-hidden rounded-full bg-border"
                        role="progressbar"
                        aria-label="Progression du formulaire"
                        aria-valuemin="1"
                        aria-valuemax="3"
                        aria-valuenow="1"
                        id="progress-container"
                    >
                        <div
                            id="progress-bar"
                            class="h-full rounded-full bg-primary transition-all duration-300"
                            style="width: 33.333%"
                        ></div>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-2 text-center text-xs sm:text-sm">

                        <div id="step-label-1" class="font-bold text-primary-dark">
                            Identité
                        </div>

                        <div id="step-label-2" class="text-slate-400">
                            Contact
                        </div>

                        <div id="step-label-3" class="text-slate-400">
                            Vos besoins
                        </div>

                    </div>

                </div>

                {{-- =========================================
                     ÉTAPE 1 : IDENTITÉ
                ========================================== --}}

                <section data-step="1" aria-labelledby="step-title-1">

                    <div class="mb-4">

                        <span class="mb-2 inline-flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-xs font-extrabold text-primary-dark">
                            01
                        </span>

                        <h2
                            id="step-title-1"
                            tabindex="-1"
                            class="mb-1 text-lg font-extrabold tracking-tight text-text sm:text-xl"
                        >
                            Faisons connaissance
                        </h2>

                        <p class="text-sm leading-6 text-muted">
                            Commençons par les informations qui permettront
                            d’identifier votre dossier.
                        </p>

                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>

                            <label for="last_name" class="mb-1.5 block text-sm font-bold text-text">
                                Nom <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="last_name"
                                name="last_name"
                                type="text"
                                required
                                maxlength="100"
                                autocomplete="family-name"
                                placeholder="Votre nom de famille"
                                class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                            >

                        </div>

                        <div>

                            <label for="first_name" class="mb-1.5 block text-sm font-bold text-text">
                                Prénoms <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="first_name"
                                name="first_name"
                                type="text"
                                required
                                maxlength="150"
                                autocomplete="given-name"
                                placeholder="Votre ou vos prénoms"
                                class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                            >

                        </div>

                    </div>

                </section>

                {{-- =========================================
                     ÉTAPE 2 : CONTACT
                ========================================== --}}

                <section data-step="2" aria-labelledby="step-title-2" hidden>

                    <div class="mb-4">

                        <span class="mb-2 inline-flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-xs font-extrabold text-primary-dark">
                            02
                        </span>

                        <h2
                            id="step-title-2"
                            tabindex="-1"
                            class="mb-1 text-lg font-extrabold tracking-tight text-text sm:text-xl"
                        >
                            Comment vous contacter ?
                        </h2>

                        <p class="text-sm leading-6 text-muted">
                            Ces informations nous aideront à vous contacter
                            au sujet de votre parcours.
                        </p>

                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>

                            <label for="phone" class="mb-1.5 block text-sm font-bold text-text">
                                Téléphone / WhatsApp <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                required
                                maxlength="30"
                                autocomplete="tel"
                                placeholder="Votre numéro de téléphone"
                                class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                            >

                        </div>

                        <div>

                            <label for="email" class="mb-1.5 block text-sm font-bold text-text">
                                Adresse e-mail
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                maxlength="255"
                                autocomplete="email"
                                placeholder="exemple@domaine.com"
                                class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                            >

                            <p class="mt-1 text-xs text-muted">
                                Facultatif.
                            </p>

                        </div>

                        <div class="sm:col-span-2">

                            <label for="city" class="mb-1.5 block text-sm font-bold text-text">
                                Ville / Commune
                            </label>

                            <input
                                id="city"
                                name="city"
                                type="text"
                                maxlength="255"
                                autocomplete="address-level2"
                                placeholder="Votre ville ou commune"
                                class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                            >

                            <p class="mt-1 text-xs text-muted">
                                Facultatif.
                            </p>

                        </div>

                    </div>

                </section>

                {{-- =========================================
                     ÉTAPE 3 : BESOINS
                ========================================== --}}

                <section data-step="3" aria-labelledby="step-title-3" hidden>

                    <div class="mb-4">

                        <span class="mb-2 inline-flex h-8 w-8 items-center justify-center rounded-lg bg-primary-light text-xs font-extrabold text-primary-dark">
                            03
                        </span>

                        <h2
                            id="step-title-3"
                            tabindex="-1"
                            class="mb-1 text-lg font-extrabold tracking-tight text-text sm:text-xl"
                        >
                            Parlez-nous de vos besoins
                        </h2>

                        <p class="text-sm leading-6 text-muted">
                            Expliquez-nous ce que vous recherchez afin de mieux
                            préparer votre orientation.
                        </p>

                    </div>

                    <div>

                        <label for="need" class="mb-1.5 block text-sm font-bold text-text">
                            Quels sont vos besoins et vos objectifs ?
                        </label>

                        <textarea
                            id="need"
                            name="need"
                            rows="4"
                            maxlength="1000"
                            placeholder="Ex. : trouver un emploi, renforcer mes compétences, créer une entreprise ou développer mon activité..."
                            class="w-full resize-y rounded-xl border border-border bg-white px-4 py-3 text-sm leading-6 text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                        ></textarea>

                        <div class="mt-1.5 flex justify-between gap-3 text-xs text-muted">

                            <span>Facultatif</span>

                            <span id="need-counter">0 / 1000</span>

                        </div>

                    </div>

                    <div class="mt-4 flex gap-3 rounded-xl border border-primary/15 bg-primary-light/60 p-3">

                        <span class="mt-0.5 shrink-0 text-primary-dark" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 16v-4"/>
                                <path d="M12 8h.01"/>
                            </svg>
                        </span>

                        <p class="text-xs leading-6 text-primary-dark sm:text-sm">
                            Après validation, votre dossier sera créé et vous
                            pourrez poursuivre avec le questionnaire d’orientation.
                        </p>

                    </div>

                </section>

                {{-- =========================================
                     MESSAGES
                ========================================== --}}

                <div
                    id="form-message"
                    role="alert"
                    aria-live="polite"
                    class="hidden rounded-xl border px-4 py-3 text-sm leading-6"
                ></div>

                {{-- =========================================
                     NAVIGATION
                ========================================== --}}

                <div class="flex flex-col-reverse gap-3 border-t border-border pt-4 sm:flex-row sm:justify-between">

                    <button
                        type="button"
                        id="previous-button"
                        class="hidden w-full items-center justify-center rounded-xl border border-border bg-white px-6 py-3 text-sm font-bold text-muted transition hover:border-primary hover:bg-background hover:text-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/10 sm:w-auto"
                    >
                        <span aria-hidden="true" class="mr-2">←</span>
                        Précédent
                    </button>

                    <button
                        type="button"
                        id="next-button"
                        class="flex w-full items-center justify-center rounded-xl bg-primary px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20 sm:ml-auto sm:w-auto"
                    >
                        Suivant
                        <span aria-hidden="true" class="ml-2">→</span>
                    </button>

                    <button
                        type="submit"
                        id="submit-button"
                        class="hidden w-full items-center justify-center rounded-xl bg-primary px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-60 sm:ml-auto sm:w-auto"
                    >
                        <span id="submit-button-text">Créer mon dossier</span>
                    </button>

                </div>

            </form>

        </div>

        {{-- =========================================
             CONFIDENTIALITÉ
        ========================================== --}}

        <p class="mx-auto mt-3 max-w-xl text-center text-xs leading-5 text-muted">
            Les informations communiquées sont utilisées pour la création
            et le suivi de votre dossier dans le cadre de votre parcours
            d'orientation et d'accompagnement.
        </p>

    </div>

</section>

{{-- =========================================
     JAVASCRIPT — LOGIQUE EXISTANTE CONSERVÉE
========================================== --}}

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('beneficiary-information-form');
    const steps = Array.from(form.querySelectorAll('[data-step]'));

    const previousButton = document.getElementById('previous-button');
    const nextButton = document.getElementById('next-button');
    const submitButton = document.getElementById('submit-button');
    const submitButtonText = document.getElementById('submit-button-text');

    const message = document.getElementById('form-message');
    const progressBar = document.getElementById('progress-bar');
    const progressContainer = document.getElementById('progress-container');
    const stepCounter = document.getElementById('step-counter');
    const stepPercentage = document.getElementById('step-percentage');

    const needField = document.getElementById('need');
    const needCounter = document.getElementById('need-counter');

    let currentStep = 1;
    let isSubmitting = false;

    function hideMessage() {
        message.textContent = '';
        message.className =
            'hidden rounded-xl border px-4 py-3 text-sm leading-6';
    }

    function showMessage(text, type = 'error') {
        message.textContent = text;
        message.className =
            'rounded-xl border px-4 py-3 text-sm leading-6';

        if (type === 'error') {
            message.classList.add(
                'border-red-200',
                'bg-red-50',
                'text-red-800'
            );
        } else {
            message.classList.add(
                'border-primary/20',
                'bg-primary-light',
                'text-primary-dark'
            );
        }

        message.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function updateProgress() {
        const totalSteps = steps.length;
        const percentage = Math.round((currentStep / totalSteps) * 100);

        stepCounter.textContent = `Étape ${currentStep} sur ${totalSteps}`;
        stepPercentage.textContent = `${percentage} %`;
        progressBar.style.width = `${(currentStep / totalSteps) * 100}%`;

        progressContainer.setAttribute('aria-valuenow', currentStep);

        for (let i = 1; i <= totalSteps; i++) {
            const label = document.getElementById(`step-label-${i}`);

            label.classList.toggle('font-semibold', i === currentStep);
            label.classList.toggle('text-primary-dark', i === currentStep);
            label.classList.toggle('text-slate-400', i !== currentStep);
        }
    }

    function displayStep(stepNumber) {
        currentStep = stepNumber;

        steps.forEach((step) => {
            step.hidden = Number(step.dataset.step) !== currentStep;
        });

        previousButton.classList.toggle('hidden', currentStep === 1);
        nextButton.classList.toggle('hidden', currentStep === steps.length);
        submitButton.classList.toggle('hidden', currentStep !== steps.length);

        hideMessage();
        updateProgress();

        const heading = document.getElementById(`step-title-${currentStep}`);
        heading?.focus({ preventScroll: true });

        window.scrollTo({
            top: form.getBoundingClientRect().top + window.scrollY - 24,
            behavior: 'smooth'
        });
    }

    function validateCurrentStep() {
        const currentSection = steps[currentStep - 1];
        const fields = Array.from(
            currentSection.querySelectorAll('input, textarea, select')
        );

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        return true;
    }

    nextButton.addEventListener('click', () => {
        hideMessage();

        if (!validateCurrentStep()) {
            return;
        }

        displayStep(Math.min(currentStep + 1, steps.length));
    });

    previousButton.addEventListener('click', () => {
        if (currentStep > 1) {
            displayStep(currentStep - 1);
        }
    });

    needField.addEventListener('input', () => {
        needCounter.textContent = `${needField.value.length} / 1000`;
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (isSubmitting) {
            return;
        }

        hideMessage();

        // Vérifie aussi les champs des étapes précédentes avant l'envoi.
        for (let i = 0; i < steps.length; i++) {
            const fields = Array.from(
                steps[i].querySelectorAll('input, textarea, select')
            );

            const invalidField = fields.find((field) => !field.checkValidity());

            if (invalidField) {
                displayStep(i + 1);
                invalidField.reportValidity();
                return;
            }
        }

        isSubmitting = true;
        submitButton.disabled = true;
        submitButtonText.textContent = 'Création du dossier...';

        try {
            const response = await fetch(
                @json(route('beneficiary.information.store')),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector(
                            'input[name="_token"]'
                        ).value
                    },
                    body: new FormData(form)
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                const errors = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : data.message;

                if (data.resume_url) {
                    showMessage(
                        `${errors || 'Un dossier est déjà en cours.'} Utilisez la page de reprise pour continuer votre parcours.`
                    );

                    const link = document.createElement('a');
                    link.href = data.resume_url;
                    link.textContent = ' Reprendre mon parcours';
                    link.className =
                        'ml-1 inline-block font-semibold underline';

                    message.appendChild(link);
                    return;
                }

                throw new Error(
                    errors || 'Impossible de créer votre dossier.'
                );
            }

            window.location.href =
                data.redirect || @json(url('/orientation'));

        } catch (error) {
            showMessage(
                error.message || 'Une erreur est survenue. Veuillez réessayer.'
            );
        } finally {
            isSubmitting = false;
            submitButton.disabled = false;
            submitButtonText.textContent = 'Créer mon dossier';
        }
    });

    displayStep(1);
});
</script>

@endsection
