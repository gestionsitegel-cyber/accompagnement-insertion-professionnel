@extends('layouts.public')

@section('title', 'Reprendre mon parcours')

@section('content')

{{-- =========================================
     REPRENDRE MON PARCOURS
     IDENTITÉ VISUELLE GEL SUD BÉNIN
========================================= --}}

<section class="relative isolate min-h-[calc(100vh-80px)] overflow-hidden bg-background px-5 py-5 sm:px-8 sm:py-7">

    {{-- Décorations d'arrière-plan --}}
    <div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-96 w-96 rounded-full bg-primary-light/70 blur-3xl"></div>

    <div class="pointer-events-none absolute -bottom-32 -left-32 -z-10 h-96 w-96 rounded-full bg-primary-light/50 blur-3xl"></div>

    <div class="mx-auto max-w-2xl">

        {{-- En-tête --}}
        <div class="mb-5 text-center">
            
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-text sm:text-3xl">
                Reprendre mon parcours
            </h1>

            <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-muted sm:text-base">
                Vous avez déjà commencé votre parcours ?
                Retrouvez votre dossier en renseignant la référence
                de votre dossier et le numéro de téléphone utilisé
                lors de votre inscription.
            </p>

        </div>

        {{-- Carte principale --}}
        <div class="overflow-hidden rounded-[28px] border border-border bg-white shadow-md">

            {{-- Bandeau supérieur --}}
            <div class="h-1.5 w-full bg-primary"></div>

            <div class="p-5 sm:p-6">

                {{-- Information importante --}}
                <div class="mb-5 rounded-xl border border-primary/15 bg-primary-light/60 p-3 sm:p-4">

                    <div class="flex items-start gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-primary-dark shadow-sm">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v3.75m0 3h.008v.008H12v-.008ZM10.29 3.86 1.82 18.02A1.75 1.75 0 0 0 3.32 20.7h17.36a1.75 1.75 0 0 0 1.5-2.68L13.71 3.86a2 2 0 0 0-3.42 0Z"
                                />
                            </svg>

                        </div>

                        <div>
                            <p class="font-bold text-text">
                                Information importante
                            </p>

                            <p class="mt-1 text-sm leading-6 text-muted">
                                Veillez à utiliser le même numéro de téléphone
                                que celui renseigné lors de la création de votre dossier.
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Message dynamique --}}
                <div
                    id="resume-message"
                    role="alert"
                    aria-live="polite"
                    class="mb-6 hidden rounded-xl border px-4 py-3 text-sm leading-6"
                ></div>

                {{-- Formulaire --}}
                <form id="resume-form" class="space-y-4">

                    @csrf

                    {{-- Référence --}}
                    <div>

                        <label
                            for="reference"
                            class="mb-2 block text-sm font-bold text-text"
                        >
                            Référence du dossier
                            <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="text"
                            id="reference"
                            name="reference"
                            maxlength="30"
                            placeholder="Ex. : BEN-20261027-ABC123"
                            autocomplete="off"
                            required
                            class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-text outline-none transition duration-200 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10"
                        >

                        <p class="mt-2 text-xs leading-5 text-muted">
                            Cette référence figure sur le dossier créé lors de votre inscription.
                        </p>

                    </div>

                    {{-- Téléphone --}}
                    <div>

                        <label
                            for="phone"
                            class="mb-2 block text-sm font-bold text-text"
                        >
                            Numéro de téléphone
                            <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            maxlength="30"
                            autocomplete="tel"
                            placeholder="Saisissez votre numéro de téléphone"
                            required
                            class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-text outline-none transition duration-200 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10"
                        >

                    </div>

                    {{-- Bouton principal --}}
                    <button
                        type="submit"
                        id="resume-button"
                        class="group flex w-full items-center justify-center gap-3 rounded-xl bg-primary px-6 py-3 font-bold text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-primary-dark hover:shadow-md focus:outline-none focus:ring-4 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-60"
                    >

                        <span id="resume-button-text">
                            Reprendre mon parcours
                        </span>

                        <svg
                            id="resume-button-icon"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 7l5 5m0 0-5 5m5-5H6"
                            />
                        </svg>

                        <svg
                            id="resume-spinner"
                            class="hidden h-5 w-5 animate-spin"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            />

                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 0 1 8-8V0C5.37 0 0 5.37 0 12h4z"
                            />
                        </svg>

                    </button>

                </form>

                {{-- Séparateur --}}
                <div class="my-4 flex items-center gap-4">
                    <div class="h-px flex-1 bg-border"></div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">
                        Ou
                    </span>
                    <div class="h-px flex-1 bg-border"></div>
                </div>

                {{-- Nouveau parcours --}}
                <div class="text-center">

                    <p class="text-sm text-muted">
                        Vous n’avez pas encore de dossier ?
                    </p>

                    <a
                        href="{{ route('beneficiary.information') }}"
                        class="group mt-2 inline-flex items-center gap-2 text-sm font-bold text-primary-dark transition hover:text-primary"
                    >
                        Démarrer un nouveau parcours

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5 12h14m-7-7 7 7-7 7"
                            />
                        </svg>

                    </a>

                </div>

            </div>

        </div>

        {{-- Mention de sécurité --}}
        <p class="mt-3 text-center text-xs leading-5 text-muted">
            Vos informations permettent de retrouver votre dossier
            et de poursuivre votre accompagnement.
        </p>

    </div>

</section>

{{-- =========================================
     JAVASCRIPT — LOGIQUE EXISTANTE CONSERVÉE
========================================= --}}

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('resume-form');
    const message = document.getElementById('resume-message');
    const button = document.getElementById('resume-button');
    const buttonText = document.getElementById('resume-button-text');
    const buttonIcon = document.getElementById('resume-button-icon');
    const spinner = document.getElementById('resume-spinner');

    function showMessage(text, type = 'error') {
        message.textContent = text;

        message.className = 'mb-6 rounded-xl border px-4 py-3 text-sm leading-6';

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
    }

    function hideMessage() {
        message.textContent = '';
        message.className =
            'mb-6 hidden rounded-xl border px-4 py-3 text-sm leading-6';
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideMessage();

        button.disabled = true;
        buttonText.textContent = 'Recherche de votre dossier...';
        buttonIcon.classList.add('hidden');
        spinner.classList.remove('hidden');

        try {
            const response = await fetch(
                @json(route('beneficiary.resume')),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector(
                            '[name="_token"]'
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

                throw new Error(
                    errors || 'Impossible de reprendre votre parcours. Vérifiez vos informations.'
                );
            }

            if (!data.redirect) {
                throw new Error(
                    'Votre dossier a été retrouvé, mais la destination du parcours est indisponible.'
                );
            }

            window.location.href = data.redirect;

        } catch (error) {
            showMessage(
                error.message || 'Une erreur est survenue. Veuillez réessayer.'
            );
        } finally {
            button.disabled = false;
            buttonText.textContent = 'Reprendre mon parcours';
            buttonIcon.classList.remove('hidden');
            spinner.classList.add('hidden');
        }
    });
});
</script>

@endsection
