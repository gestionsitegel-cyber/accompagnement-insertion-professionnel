
@extends('layouts.public')

@section('title', 'Informations du bénéficiaire')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-12">

    <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">
        Votre parcours
    </p>

    <h1 class="mb-3 text-3xl font-bold text-gray-900">
        Commençons votre parcours
    </h1>

    <p class="mb-8 leading-relaxed text-gray-600">
        Quelques informations nous permettront de créer votre dossier
        et de vous orienter vers l’accompagnement adapté à vos besoins.
    </p>

    <form
        id="beneficiary-information-form"
        class="space-y-8"
        novalidate
    >
        @csrf

        {{-- Progression --}}
        <div class="mb-8">
            <div class="mb-3 flex items-center justify-between gap-3">
                <span id="step-counter" class="text-sm font-semibold text-blue-700">
                    Étape 1 sur 3
                </span>

                <span id="step-percentage" class="text-sm text-gray-500">
                    33 %
                </span>
            </div>

            <div
                class="h-2 overflow-hidden rounded-full bg-gray-200"
                role="progressbar"
                aria-label="Progression du formulaire"
                aria-valuemin="1"
                aria-valuemax="3"
                aria-valuenow="1"
                id="progress-container"
            >
                <div
                    id="progress-bar"
                    class="h-full rounded-full bg-blue-700 transition-all duration-300"
                    style="width: 33.333%"
                ></div>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs sm:text-sm">
                <div id="step-label-1" class="font-semibold text-blue-700">
                    Identité
                </div>
                <div id="step-label-2" class="text-gray-400">
                    Contact
                </div>
                <div id="step-label-3" class="text-gray-400">
                    Vos besoins
                </div>
            </div>
        </div>

        {{-- Étape 1 : Identité --}}
        <section data-step="1" aria-labelledby="step-title-1">
            <div class="mb-6">
                <h2 id="step-title-1" class="mb-2 text-xl font-bold text-gray-900">
                    Faisons connaissance
                </h2>

                <p class="text-sm leading-6 text-gray-600">
                    Commençons par les informations qui permettront
                    d’identifier votre dossier.
                </p>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="last_name" class="mb-2 block text-sm font-semibold text-gray-800">
                        Nom <span class="text-red-600">*</span>
                    </label>

                    <input
                        id="last_name"
                        name="last_name"
                        type="text"
                        required
                        maxlength="100"
                        autocomplete="family-name"
                        placeholder="Votre nom de famille"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="first_name" class="mb-2 block text-sm font-semibold text-gray-800">
                        Prénoms <span class="text-red-600">*</span>
                    </label>

                    <input
                        id="first_name"
                        name="first_name"
                        type="text"
                        required
                        maxlength="150"
                        autocomplete="given-name"
                        placeholder="Votre ou vos prénoms"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
                    >
                </div>
            </div>
        </section>

        {{-- Étape 2 : Contact --}}
        <section data-step="2" aria-labelledby="step-title-2" hidden>
            <div class="mb-6">
                <h2 id="step-title-2" class="mb-2 text-xl font-bold text-gray-900">
                    Comment vous contacter ?
                </h2>

                <p class="text-sm leading-6 text-gray-600">
                    Ces informations nous aideront à vous contacter
                    au sujet de votre parcours.
                </p>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-gray-800">
                        Téléphone / WhatsApp <span class="text-red-600">*</span>
                    </label>

                    <input
                        id="phone"
                        name="phone"
                        type="tel"
                        required
                        maxlength="30"
                        autocomplete="tel"
                        placeholder="Votre numéro de téléphone"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-800">
                        Adresse e-mail
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        maxlength="255"
                        autocomplete="email"
                        placeholder="exemple@domaine.com"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
                    >
                    <p class="mt-2 text-sm text-gray-500">
                        Facultatif.
                    </p>
                </div>

                <div>
                    <label for="city" class="mb-2 block text-sm font-semibold text-gray-800">
                        Ville / Commune
                    </label>

                    <input
                        id="city"
                        name="city"
                        type="text"
                        maxlength="255"
                        autocomplete="address-level2"
                        placeholder="Votre ville ou commune"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
                    >
                    <p class="mt-2 text-sm text-gray-500">
                        Facultatif.
                    </p>
                </div>
            </div>
        </section>

        {{-- Étape 3 : Besoins --}}
        <section data-step="3" aria-labelledby="step-title-3" hidden>
            <div class="mb-6">
                <h2 id="step-title-3" class="mb-2 text-xl font-bold text-gray-900">
                    Parlez-nous de vos besoins
                </h2>

                <p class="text-sm leading-6 text-gray-600">
                    Expliquez-nous ce que vous recherchez afin de mieux
                    préparer votre orientation.
                </p>
            </div>

            <div>
                <label for="need" class="mb-2 block text-sm font-semibold text-gray-800">
                    Quels sont vos besoins et vos objectifs ?
                </label>

                <textarea
                    id="need"
                    name="need"
                    rows="6"
                    maxlength="1000"
                    placeholder="Ex. : trouver un emploi, renforcer mes compétences, créer une entreprise ou développer mon activité..."
                    class="w-full resize-y rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
                ></textarea>

                <div class="mt-2 flex justify-between gap-3 text-sm text-gray-500">
                    <span>Facultatif</span>
                    <span id="need-counter">0 / 1000</span>
                </div>
            </div>

            <div class="mt-6 rounded-lg border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm leading-6 text-blue-900">
                    Après validation, votre dossier sera créé et vous
                    pourrez poursuivre avec le questionnaire d’orientation.
                </p>
            </div>
        </section>

        {{-- Messages --}}
        <div
            id="form-message"
            role="alert"
            aria-live="polite"
            class="hidden rounded-lg border px-4 py-3 text-sm leading-6"
        ></div>

        {{-- Navigation --}}
        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-between">
            <button
                type="button"
                id="previous-button"
                class="hidden w-full items-center justify-center rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-100 sm:w-auto"
            >
                <span aria-hidden="true" class="mr-2">←</span>
                Précédent
            </button>

            <button
                type="button"
                id="next-button"
                class="flex w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200 sm:ml-auto sm:w-auto"
            >
                Suivant
                <span aria-hidden="true" class="ml-2">→</span>
            </button>

            <button
                type="submit"
                id="submit-button"
                class="hidden w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200 disabled:cursor-not-allowed disabled:opacity-60 sm:ml-auto sm:w-auto"
            >
                <span id="submit-button-text">Créer mon dossier</span>
            </button>
        </div>
    </form>
</div>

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
            'hidden rounded-lg border px-4 py-3 text-sm leading-6';
    }

    function showMessage(text, type = 'error') {
        message.textContent = text;
        message.className =
            'rounded-lg border px-4 py-3 text-sm leading-6';

        if (type === 'error') {
            message.classList.add(
                'border-red-200',
                'bg-red-50',
                'text-red-800'
            );
        } else {
            message.classList.add(
                'border-blue-200',
                'bg-blue-50',
                'text-blue-800'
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
            label.classList.toggle('text-blue-700', i === currentStep);
            label.classList.toggle('text-gray-400', i !== currentStep);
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
