
@extends('layouts.public')

@section('content')

<div class="min-h-screen bg-[#F8FBFD] py-10">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

        {{-- AFFICHAGE DES RÉSULTATS --}}
        @if(!empty($result) || session('porteur_projet_result'))

            @php
                $diagnosticResult = $result ?? session('porteur_projet_result');
            @endphp

            <div class="rounded-2xl border border-[#E5EDF2] bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6 text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#EAF8FD] text-2xl text-[#008EC4]">
                        ✓
                    </div>

                    <p class="text-sm font-semibold uppercase tracking-wide text-[#008EC4]">
                        Diagnostic terminé
                    </p>

                    <h1 class="mt-2 text-2xl font-bold text-[#17212B]">
                        Résultat de votre évaluation
                    </h1>

                    <p class="mt-2 text-sm text-[#64748B]">
                        Votre dossier a été transmis à l’administration.
                        Vous pouvez consulter son évolution dans votre espace de suivi.
                    </p>
                </div>

                <div class="rounded-xl bg-[#EAF8FD] p-6 text-center">
                    <p class="text-sm font-medium text-[#64748B]">
                        Votre score
                    </p>

                    <p class="mt-2 text-4xl font-bold tabular-nums text-[#008EC4]">
                        {{ number_format((float) data_get($diagnosticResult, 'score', 0), 0, ',', ' ') }}

                        <span class="text-xl font-semibold">
                            / {{ data_get($diagnosticResult, 'max_score', 36) }}
                        </span>
                    </p>

                    @if(data_get($diagnosticResult, 'percentage') !== null)
                        <p class="mt-1 text-sm text-[#64748B]">
                            {{ number_format((float) data_get($diagnosticResult, 'percentage'), 1, ',', ' ') }} %
                        </p>
                    @endif
                </div>

                <div class="mt-6">
                    <h2 class="text-xl font-bold text-[#17212B]">
                        {{ data_get($diagnosticResult, 'label') }}
                    </h2>

                    <p class="mt-3 leading-7 text-[#64748B]">
                        {{ data_get($diagnosticResult, 'description') }}
                    </p>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">

                    @if(data_get($diagnosticResult, 'id'))
                        <a href="{{ route('diagnostic.porteur-projet.results', data_get($diagnosticResult, 'id')) }}"
                           class="inline-flex items-center justify-center rounded-lg border border-[#00A8E8] px-5 py-3 font-semibold text-[#008EC4] transition hover:bg-[#EAF8FD]">
                            Voir le résultat détaillé
                        </a>
                    @endif

                    <a href="{{ route('beneficiary.tracking') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-[#00A8E8] px-5 py-3 font-semibold text-white transition hover:bg-[#008EC4]">
                        Accéder à mon espace de suivi
                    </a>

                </div>
            </div>

        @else

            {{-- EN-TÊTE --}}
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-[#008EC4]">
                    Diagnostic bénéficiaire
                </p>

                <h1 class="mt-2 text-2xl font-bold text-[#17212B] sm:text-3xl">
                    Questionnaire – Porteur de projet
                </h1>

                <p class="mt-2 text-[#64748B]">
                    Répondez aux questions suivantes afin d’évaluer la préparation de votre projet.
                </p>
            </div>

            {{-- ERREURS DE VALIDATION --}}
            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                    <p class="font-semibold">
                        Certaines réponses nécessitent votre attention :
                    </p>

                    <ul class="mt-2 list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            {{-- FORMULAIRE --}}
            <form id="porteur-projet-form"
                  method="POST"
                  action="{{ route('diagnostic.porteur-projet.submit') }}"
                  class="rounded-2xl border border-[#E5EDF2] bg-white p-5 shadow-sm sm:p-8">

                @csrf

                <input type="hidden"
                       name="questionnaire_session_id"
                       value="{{ $questionnaireSession->id }}">

                {{-- PROGRESSION --}}
                <div class="mb-7">

                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-semibold text-[#17212B]">
                            Progression
                        </span>

                        <span id="progress-label" class="text-[#64748B]">
                            Étape 1 / {{ $sections->count() }}
                        </span>
                    </div>

                    <div class="h-2 overflow-hidden rounded-full bg-[#EAF8FD]">
                        <div id="progress-bar"
                             class="h-full rounded-full bg-[#00A8E8] transition-all"
                             style="width: 0%">
                        </div>
                    </div>

                </div>

                {{-- SECTIONS DU QUESTIONNAIRE --}}
                @foreach($sections as $sectionIndex => $section)

                    <section class="question-step {{ $sectionIndex === 0 ? '' : 'hidden' }}"
                             data-step="{{ $sectionIndex }}">

                        <div class="mb-6 border-b border-[#E5EDF2] pb-4">

                            <p class="text-sm font-semibold text-[#008EC4]">
                                Étape {{ $sectionIndex + 1 }}
                            </p>

                            <h2 class="mt-1 text-xl font-bold text-[#17212B]">
                                {{ $section->title }}
                            </h2>

                            @if($section->description)
                                <p class="mt-2 text-sm text-[#64748B]">
                                    {{ $section->description }}
                                </p>
                            @endif

                        </div>

                        <div class="space-y-7">

                            {{-- QUESTIONS --}}
                            @foreach($section->questions as $question)

                                @php
                                    $old = $previousAnswers[$question->id] ?? [];

                                    $oldOptionId = old(
                                        "answers.{$question->id}.option_id",
                                        $old['option_id'] ?? null
                                    );

                                    $oldOptionIds = old(
                                        "answers.{$question->id}.option_ids",
                                        $old['option_ids'] ?? []
                                    );

                                    $oldOtherText = old(
                                        "answers.{$question->id}.other_text",
                                        $old['other_text'] ?? ''
                                    );

                                    $oldOptionIds = (array) $oldOptionIds;

                                    $selectedOther = collect($question->options)
                                        ->contains(function ($option) use ($oldOptionId, $oldOptionIds) {
                                            return $option->code === 'autre'
                                                && (
                                                    (string) $option->id === (string) $oldOptionId
                                                    || in_array($option->id, $oldOptionIds)
                                                );
                                        });
                                @endphp

                                <fieldset class="question-card"
                                          data-question-id="{{ $question->id }}"
                                          data-required="{{ $question->is_required ? '1' : '0' }}">

                                    <legend class="mb-3 font-semibold leading-6 text-[#17212B]">

                                        {{ $question->label }}

                                        @if($question->is_required)
                                            <span class="text-red-500">*</span>
                                        @endif

                                    </legend>

                                    @if($question->description)
                                        <p class="mb-3 text-sm text-[#64748B]">
                                            {{ $question->description }}
                                        </p>
                                    @endif

                                    {{-- OPTIONS --}}
                                    <div class="space-y-2">

                                        @foreach($question->options as $option)

                                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-[#E5EDF2] p-3 transition hover:border-[#00A8E8] hover:bg-[#F8FBFD]">

                                                @if($question->question_type === 'multiple_choice')

                                                    <input type="checkbox"
                                                           name="answers[{{ $question->id }}][option_ids][]"
                                                           value="{{ $option->id }}"
                                                           data-option-code="{{ $option->code }}"
                                                           @checked(in_array($option->id, $oldOptionIds))
                                                           class="mt-1 h-4 w-4 rounded border-[#CBD5E1] text-[#00A8E8] focus:ring-[#00A8E8]">

                                                @else

                                                    <input type="radio"
                                                           name="answers[{{ $question->id }}][option_id]"
                                                           value="{{ $option->id }}"
                                                           data-option-code="{{ $option->code }}"
                                                           @checked((string) $oldOptionId === (string) $option->id)
                                                           class="mt-1 h-4 w-4 border-[#CBD5E1] text-[#00A8E8] focus:ring-[#00A8E8]">

                                                @endif

                                                <span class="text-sm leading-6 text-[#334155]">
                                                    {{ $option->label }}
                                                </span>

                                            </label>

                                        @endforeach

                                    </div>

                                    {{-- RÉPONSE AUTRE --}}
                                    @if(data_get($question->metadata, 'allow_other'))

                                        <div class="other-answer mt-3 {{ $selectedOther ? '' : 'hidden' }}">

                                            <label class="mb-1 block text-sm font-medium text-[#334155]">
                                                Précisez votre réponse
                                            </label>

                                            <input type="text"
                                                   name="answers[{{ $question->id }}][other_text]"
                                                   value="{{ $oldOtherText }}"
                                                   maxlength="1000"
                                                   class="w-full rounded-lg border border-[#E5EDF2] px-3 py-2 text-sm focus:border-[#00A8E8] focus:outline-none focus:ring-2 focus:ring-[#00A8E8]/20"
                                                   placeholder="Votre précision...">

                                        </div>

                                    @endif

                                    <p class="question-error mt-2 hidden text-sm text-red-600">
                                        Veuillez répondre à cette question.
                                    </p>

                                </fieldset>

                            @endforeach

                        </div>

                    </section>

                @endforeach

                {{-- NAVIGATION --}}
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-[#E5EDF2] pt-6 sm:flex-row sm:items-center sm:justify-between">

                    <button type="submit"
                            formaction="{{ route('diagnostic.porteur-projet.save-exit') }}"
                            formnovalidate
                            class="rounded-lg border border-[#CBD5E1] px-4 py-3 text-sm font-semibold text-[#475569] transition hover:bg-[#F8FBFD]">
                        Enregistrer et quitter
                    </button>

                    <div class="flex gap-3">

                        <button type="button"
                                id="previous-step"
                                class="hidden rounded-lg border border-[#CBD5E1] px-5 py-3 text-sm font-semibold text-[#475569] hover:bg-[#F8FBFD]">
                            Précédent
                        </button>

                        <button type="button"
                                id="next-step"
                                class="rounded-lg bg-[#00A8E8] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#008EC4]">
                            Suivant
                        </button>

                        <button type="submit"
                                id="submit-diagnostic"
                                class="hidden rounded-lg bg-[#00A8E8] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#008EC4]">
                            Soumettre le diagnostic
                        </button>

                    </div>

                </div>

            </form>

        @endif

    </div>
</div>

{{-- JAVASCRIPT DU QUESTIONNAIRE --}}
@if(empty($result) && !session('porteur_projet_result'))

<script>
document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('porteur-projet-form');

    if (!form) return;

    const steps = [...form.querySelectorAll('.question-step')];

    const previous = document.getElementById('previous-step');
    const next = document.getElementById('next-step');
    const submit = document.getElementById('submit-diagnostic');

    const progress = document.getElementById('progress-bar');
    const progressLabel = document.getElementById('progress-label');

    let current = 0;

    if (steps.length === 0) {
        next.disabled = true;
        submit.disabled = true;
        return;
    }

    function update() {

        steps.forEach((step, index) => {
            step.classList.toggle('hidden', index !== current);
        });

        previous.classList.toggle('hidden', current === 0);

        next.classList.toggle(
            'hidden',
            current === steps.length - 1
        );

        submit.classList.toggle(
            'hidden',
            current !== steps.length - 1
        );

        progress.style.width =
            `${((current + 1) / steps.length) * 100}%`;

        progressLabel.textContent =
            `Étape ${current + 1} / ${steps.length}`;

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function questionAnswered(fieldset) {

        const radios = [
            ...fieldset.querySelectorAll('input[type="radio"]')
        ];

        const checks = [
            ...fieldset.querySelectorAll('input[type="checkbox"]')
        ];

        if (radios.length) {
            return radios.some(input => input.checked);
        }

        if (checks.length) {
            return checks.some(input => input.checked);
        }

        return true;
    }

    function validateStep() {

        let valid = true;

        const fieldsets = [
            ...steps[current].querySelectorAll('.question-card')
        ];

        fieldsets.forEach(fieldset => {

            const required = fieldset.dataset.required === '1';

            const answered = questionAnswered(fieldset);

            const error = fieldset.querySelector('.question-error');

            if (required && !answered) {

                valid = false;
                error?.classList.remove('hidden');

            } else {

                error?.classList.add('hidden');

            }

            const otherInput = fieldset.querySelector(
                '.other-answer input'
            );

            const selectedOther = [
                ...fieldset.querySelectorAll('input:checked')
            ].some(input => input.dataset.optionCode === 'autre');

            if (
                selectedOther &&
                otherInput &&
                otherInput.value.trim() === ''
            ) {

                valid = false;
                otherInput.classList.add('border-red-500');

            } else if (otherInput) {

                otherInput.classList.remove('border-red-500');

            }

        });

        return valid;
    }

    // ÉTAPE SUIVANTE
    next.addEventListener('click', () => {

        if (!validateStep()) return;

        current = Math.min(
            current + 1,
            steps.length - 1
        );

        update();

    });

    // ÉTAPE PRÉCÉDENTE
    previous.addEventListener('click', () => {

        current = Math.max(current - 1, 0);

        update();

    });

    // GESTION DES RÉPONSES ET DE AUTRE
    form.addEventListener('change', event => {

        const fieldset = event.target.closest('.question-card');

        if (!fieldset) return;

        const otherBox = fieldset.querySelector('.other-answer');

        if (otherBox) {

            const selectedOther = [
                ...fieldset.querySelectorAll('input:checked')
            ].some(input => input.dataset.optionCode === 'autre');

            otherBox.classList.toggle(
                'hidden',
                !selectedOther
            );

        }

        fieldset.querySelector('.question-error')
            ?.classList.add('hidden');

    });

    // VALIDATION FINALE
    form.addEventListener('submit', event => {

        const isSaveExit = event.submitter?.hasAttribute('formaction');

        if (isSaveExit) return;

        for (let index = 0; index < steps.length; index++) {

            current = index;

            if (!validateStep()) {

                event.preventDefault();

                update();

                return;
            }

        }

    });

    update();

});
</script>

@endif

@endsection
