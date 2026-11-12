
@extends('layouts.public')

@section('title', 'Reprendre mon parcours')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-12">

    <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">
        Votre parcours
    </p>

    <h1 class="mb-3 text-3xl font-bold text-gray-900">
        Reprendre mon parcours
    </h1>

    <p class="mb-8 leading-relaxed text-gray-600">
        Vous avez déjà commencé votre parcours ?
        Retrouvez votre dossier en renseignant la référence
        de votre dossier et le numéro de téléphone utilisé
        lors de votre inscription.
    </p>

    <div class="mb-6 rounded-lg border border-blue-100 bg-blue-50 p-4">
        <div class="flex items-start gap-3">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="mt-0.5 h-5 w-5 shrink-0 text-blue-700"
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

            <p class="text-sm leading-6 text-blue-900">
                Veillez à utiliser le même numéro de téléphone
                que celui renseigné lors de la création de votre dossier.
            </p>
        </div>
    </div>

    <div
        id="resume-message"
        role="alert"
        aria-live="polite"
        class="mb-6 hidden rounded-lg border px-4 py-3 text-sm leading-6"
    ></div>

    <form id="resume-form" class="space-y-6">
        @csrf

        <div>
            <label
                for="reference"
                class="mb-2 block text-sm font-semibold text-gray-800"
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
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
            >

            <p class="mt-2 text-sm text-gray-500">
                Cette référence figure sur le dossier créé lors de votre inscription.
            </p>
        </div>

        <div>
            <label
                for="phone"
                class="mb-2 block text-sm font-semibold text-gray-800"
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
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <button
            type="submit"
            id="resume-button"
            class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200 disabled:cursor-not-allowed disabled:opacity-60"
        >
            <span id="resume-button-text">Reprendre mon parcours</span>

            <svg
                id="resume-button-icon"
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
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

    <div class="mt-8 border-t border-gray-200 pt-6 text-center">
        <p class="text-sm text-gray-600">
            Vous n’avez pas encore de dossier ?
        </p>

        <a
            href="{{ route('beneficiary.information') }}"
            class="mt-2 inline-flex items-center gap-1 font-semibold text-blue-700 transition hover:text-blue-900 hover:underline"
        >
            Démarrer un nouveau parcours

            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4"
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
        </a>
    </div>

</div>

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

        message.className = 'mb-6 rounded-lg border px-4 py-3 text-sm leading-6';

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
    }

    function hideMessage() {
        message.textContent = '';
        message.className =
            'mb-6 hidden rounded-lg border px-4 py-3 text-sm leading-6';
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
