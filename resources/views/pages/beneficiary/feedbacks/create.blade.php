
@extends('layouts.public')

@section('title', 'Donner votre avis')

@section('content')

<div class="min-h-screen bg-background px-4 py-12 sm:px-6">
    <div class="mx-auto max-w-3xl">

        {{-- En-tête --}}
        <div class="mb-8 text-center">
            <p class="mb-2 text-xs font-bold uppercase tracking-widest text-primary-dark">
                GEL Sud Bénin
            </p>

            <h1 class="text-3xl font-extrabold tracking-tight text-text sm:text-4xl">
                Votre avis nous intéresse
            </h1>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-muted">
                Votre expérience nous aide à améliorer nos services
                d'orientation, de diagnostic et d'accompagnement.
            </p>
        </div>

        {{-- Informations du bénéficiaire --}}
        <div class="mb-6 rounded-2xl border border-border bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">
                        Dossier bénéficiaire
                    </p>

                    <p class="mt-1 font-bold text-text">
                        {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                    </p>

                    <p class="mt-1 text-sm text-muted">
                        Référence : {{ $beneficiary->reference }}
                    </p>
                </div>

                @if($journey)
                    <div class="rounded-xl bg-primary-light px-4 py-3">
                        <p class="text-xs font-semibold text-primary-dark">
                            Parcours concerné
                        </p>

                        <p class="mt-1 text-sm font-bold text-text">
                            {{ $journey->journey_type === 'professional_diagnostic'
                                ? 'Diagnostic professionnel'
                                : ($journey->journey_type === 'primo_entrepreneur'
                                    ? 'Primo-Entrepreneur'
                                    : ($journey->journey_type === 'business_360'
                                        ? 'Diagnostic Entrepreneur 360°'
                                        : 'Parcours d’accompagnement')) }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Formulaire --}}
        <form
            action="{{ $journey
                ? route('beneficiary.feedback.store', $journey->id)
                : route('beneficiary.feedback.store') }}"
            method="POST"
            class="space-y-6"
        >
            @csrf

            {{-- Type de commentaire --}}
            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-text">
                    1. Quel type de commentaire souhaitez-vous déposer ?
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Vous pouvez nous transmettre un avis confidentiel ou proposer
                    un témoignage destiné à être publié sur notre site.
                </p>

                <div class="mt-5 space-y-3">
                    <label class="flex cursor-pointer gap-3 rounded-xl border border-border p-4 transition hover:border-primary">
                        <input
                            type="radio"
                            name="type"
                            value="private_feedback"
                            class="mt-1 accent-primary"
                            {{ old('type', 'private_feedback') === 'private_feedback' ? 'checked' : '' }}
                            required
                        >

                        <span>
                            <span class="block font-semibold text-text">
                                Commentaire privé
                            </span>

                            <span class="mt-1 block text-sm text-muted">
                                Votre commentaire sera uniquement consulté
                                par l'équipe habilitée de GEL Sud Bénin.
                            </span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer gap-3 rounded-xl border border-border p-4 transition hover:border-primary">
                        <input
                            type="radio"
                            name="type"
                            value="testimonial"
                            class="mt-1 accent-primary"
                            {{ old('type') === 'testimonial' ? 'checked' : '' }}
                        >

                        <span>
                            <span class="block font-semibold text-text">
                                Témoignage public
                            </span>

                            <span class="mt-1 block text-sm text-muted">
                                Vous autorisez l'équipe à examiner votre témoignage
                                en vue d'une éventuelle publication.
                            </span>
                        </span>
                    </label>
                </div>

                @error('type')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Note --}}
            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-text">
                    2. Comment évaluez-vous votre expérience ?
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Cette évaluation est facultative.
                </p>

                <div class="mt-4 flex flex-wrap gap-3">
                    @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="rating"
                                value="{{ $i }}"
                                class="peer sr-only"
                                {{ (string) old('rating') === (string) $i ? 'checked' : '' }}
                            >

                            <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-border bg-white text-lg font-bold text-muted transition peer-checked:border-primary peer-checked:bg-primary-light peer-checked:text-primary-dark hover:border-primary">
                                {{ $i }}
                            </span>
                        </label>
                    @endfor
                </div>

                @error('rating')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-3 text-xs text-muted">
                    1 : Très insatisfait(e) · 5 : Très satisfait(e)
                </p>
            </div>

            {{-- Commentaire --}}
            <div class="rounded-2xl border border-border bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-text">
                    3. Votre commentaire
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Partagez votre expérience, vos suggestions ou les points
                    que nous pourrions améliorer.
                </p>

                <textarea
                    name="comment"
                    rows="6"
                    maxlength="5000"
                    required
                    placeholder="Écrivez votre commentaire ici..."
                    class="mt-5 w-full rounded-xl border border-border bg-background px-4 py-3 text-sm text-text outline-none transition placeholder:text-muted focus:border-primary focus:ring-2 focus:ring-primary/20"
                >{{ old('comment') }}</textarea>

                @error('comment')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Consentement public --}}
            <div
                id="testimonial-consent"
                class="hidden rounded-2xl border border-primary/30 bg-primary-light/40 p-6"
            >
                <h2 class="text-lg font-bold text-text">
                    4. Autorisation de publication
                </h2>

                <p class="mt-2 text-sm leading-6 text-muted">
                    Si vous choisissez le témoignage public, votre commentaire
                    pourra être publié après validation par l'administration.
                    Vous restez libre de choisir un nom d'affichage ou de rester anonyme.
                </p>

                <div class="mt-5">
                    <label class="block text-sm font-semibold text-text">
                        Nom d'affichage (facultatif)
                    </label>

                    <input
                        type="text"
                        name="display_name"
                        value="{{ old('display_name') }}"
                        maxlength="120"
                        placeholder="Ex. : Un bénéficiaire"
                        class="mt-2 w-full rounded-xl border border-border bg-white px-4 py-3 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >

                    @error('display_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="mt-5 flex cursor-pointer items-start gap-3">
                    <input
                        type="checkbox"
                        name="publication_consent"
                        value="1"
                        id="publication-consent-checkbox"
                        class="mt-1 h-4 w-4 rounded accent-primary"
                        {{ old('publication_consent') ? 'checked' : '' }}
                    >

                    <span class="text-sm leading-6 text-text">
                        J'autorise GEL Sud Bénin à publier ce témoignage sur
                        son site internet après validation. Je comprends que
                        cette autorisation concerne uniquement le commentaire
                        et le nom d'affichage que j'ai renseigné.
                    </span>
                </label>

                @error('publication_consent')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Information de confidentialité --}}
            <div class="rounded-xl border border-border bg-white p-4">
                <div class="flex items-start gap-3">
                    <span class="text-xl">🔒</span>

                    <p class="text-sm leading-6 text-muted">
                        Votre commentaire sera soumis à modération.
                        Un commentaire privé ne sera jamais publié.
                        Un témoignage public ne sera affiché qu'après
                        vérification et validation par l'administration.
                    </p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                <a
                    href="{{ route('beneficiary.tracking') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-border bg-white px-5 py-3 text-sm font-semibold text-text transition hover:bg-gray-50"
                >
                    Retour au suivi
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark"
                >
                    Envoyer mon commentaire
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeInputs = document.querySelectorAll('input[name="type"]');
        const consentSection = document.getElementById('testimonial-consent');
        const consentCheckbox = document.getElementById('publication-consent-checkbox');

        function updateConsentVisibility() {
            const selectedType = document.querySelector('input[name="type"]:checked')?.value;
            const isTestimonial = selectedType === 'testimonial';

            consentSection.classList.toggle('hidden', !isTestimonial);
            consentCheckbox.required = isTestimonial;

            if (!isTestimonial) {
                consentCheckbox.checked = false;
            }
        }

        typeInputs.forEach(input => {
            input.addEventListener('change', updateConsentVisibility);
        });

        updateConsentVisibility();
    });
</script>

@endsection
