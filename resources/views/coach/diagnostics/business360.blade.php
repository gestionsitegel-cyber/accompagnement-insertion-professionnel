
@extends('layouts.coach')

@section('title', 'Diagnostic Entrepreneur 360°')

@section('content')

@php

    // Organisation du diagnostic en plusieurs étapes.
    $business360Steps = [

        [
            'type' => 'questionnaire',
            'title' => 'Vision et gouvernance',
            'description' => "Évaluez la vision stratégique et l'organisation de votre entreprise.",
            'sections' => ['A1', 'A2'],
        ],

        [
            'type' => 'questionnaire',
            'title' => 'Gestion financière',
            'description' => 'Évaluez la gestion financière et les possibilités de financement.',
            'sections' => ['B1', 'B2'],
        ],

        [
            'type' => 'questionnaire',
            'title' => 'Ressources humaines et opérations',
            'description' => 'Évaluez la gestion des ressources humaines et les opérations.',
            'sections' => ['C', 'D'],
        ],

        [
            'type' => 'questionnaire',
            'title' => 'Marché et innovation',
            'description' => "Évaluez le positionnement commercial, le marché et l'innovation.",
            'sections' => ['E', 'F'],
        ],

        [
            'type' => 'questionnaire',
            'title' => 'Environnement et résilience',
            'description' => "Évaluez les pratiques environnementales, l'inclusion et la gestion des risques.",
            'sections' => ['G1', 'G2', 'H'],
        ],

        [
            'type' => 'questionnaire',
            'title' => 'Partenariats et accompagnement',
            'description' => "Évaluez les partenariats, les performances et les besoins d'accompagnement.",
            'sections' => ['I', 'J', 'K'],
        ],

        [
            'type' => 'enterprise',
            'title' => 'Informations générales',
            'description' => "Renseignez les informations d'identification, de localisation et les données économiques de votre entreprise.",
            'sections' => [],
        ],

    ];

    // Classes visuelles communes aux champs du formulaire.
    $fieldClass = 'w-full rounded-xl border border-border bg-white px-3.5 py-2.5 text-sm text-text placeholder:text-muted/70 transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/10';

    $selectClass = $fieldClass . ' cursor-pointer';

    $choiceClass = 'flex h-full cursor-pointer items-start gap-3 rounded-xl border border-border bg-white p-3 transition hover:border-primary/40 hover:bg-primary-light/30 has-[:checked]:border-primary has-[:checked]:bg-primary-light/50';

    $labelClass = 'mb-1.5 block text-sm font-semibold text-text';

    // Valeurs préremplies de l'entreprise.
    $entrepriseValue = function ($field, $default = '') use ($entreprise) {
        return old(
            $field,
            $entreprise?->{$field} ?? $default
        );
    };

@endphp


<div class="mx-auto max-w-6xl px-4 py-7 sm:py-9">

    {{-- =========================================
         EN-TÊTE
    ========================================== --}}

    <div class="mb-7">

        <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-primary/15 bg-primary-light px-3 py-1.5">

            <span class="h-2 w-2 rounded-full bg-primary"></span>

            <p class="text-xs font-bold uppercase tracking-wide text-primary-dark">
                Diagnostic entrepreneurial
            </p>

        </div>

        <h1 class="text-2xl font-extrabold tracking-tight text-primary-dark sm:text-3xl">
            Diagnostic Entrepreneur 360°
        </h1>

        <div class="mt-4 rounded-xl border border-border bg-white p-4">
            <p class="text-xs font-bold uppercase tracking-wide text-muted">
                Bénéficiaire évalué
            </p>

            <p class="mt-1 text-sm font-bold text-text">
                {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
            </p>

            <p class="mt-1 text-xs text-muted">
                Référence : {{ $beneficiary->reference }}
            </p>
        </div>

        <p class="mt-2 max-w-3xl text-sm leading-6 text-muted sm:text-base">
            Ce questionnaire permet au coach d'évaluer les différentes dimensions
            de l'entreprise du bénéficiaire et d'identifier ses besoins d'accompagnement.
        </p>

        <div class="mt-4 flex items-start gap-3 rounded-xl border border-primary/15 bg-primary-light/50 p-3.5 sm:p-4">

            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-primary">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8v4m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z"/>
                </svg>

            </div>

            <div>
                <p class="text-sm font-bold text-primary-dark">
                    Important : enregistrement de l'évaluation
                </p>

                <p class="mt-1 text-sm leading-5 text-slate-700">
                    Veillez à enregistrer les réponses avant de quitter le diagnostic.
                    Les réponses sont conservées lorsque vous cliquez sur
                    « Enregistrer et quitter » ou « Valider définitivement ».
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================
         FORMULAIRE GLOBAL
    ========================================== --}}

    <form
        id="business360-form"
        method="POST"
        action="{{ route('coach.diagnostics.business360.submit', ['beneficiary' => $beneficiary->id]) }}"
    >

        @csrf

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="font-bold text-red-700">
                    La validation du diagnostic a échoué.
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <input
            type="hidden"
            name="questionnaire_session_id"
            value="{{ $questionnaireSession->id }}"
        >


        {{-- =========================================
             NAVIGATION ET PROGRESSION
        ========================================== --}}

        <div class="mb-7 rounded-2xl border border-border bg-white p-4 shadow-sm sm:p-5">

            <div class="mb-3 flex items-center justify-between gap-3">

                <div>

                    <p class="text-xs font-bold uppercase tracking-wide text-primary">
                        Progression du diagnostic
                    </p>

                    <p
                        id="business360-step-title"
                        class="mt-1 text-sm font-bold text-primary-dark"
                    >
                        Étape 1 — Vision et gouvernance
                    </p>

                </div>

                <span
                    id="business360-step-counter"
                    class="shrink-0 rounded-lg bg-primary-light px-3 py-1.5 text-xs font-bold text-primary-dark"
                >
                    1 / 7
                </span>

            </div>

            <div class="h-2 overflow-hidden rounded-full bg-background">

                <div
                    id="business360-progress"
                    class="h-full rounded-full bg-primary transition-all duration-300"
                    style="width: 14.2857%"
                ></div>

            </div>

            <div class="mt-3 grid grid-cols-7 gap-1.5">

                @foreach($business360Steps as $index => $step)

                    <div
                        data-business360-indicator="{{ $index }}"
                        class="h-1.5 rounded-full {{ $index === 0 ? 'bg-primary' : 'bg-border' }}"
                    ></div>

                @endforeach

            </div>

        </div>


        {{-- =========================================
             PARTIE 1 : ÉVALUATION DE L'ENTREPRISE
        ========================================== --}}

        <div class="mb-8">

            <div class="mb-5 flex items-start gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary text-sm font-extrabold text-white">
                    01
                </div>

                <div>

                    <h2 class="text-lg font-extrabold text-text sm:text-xl">
                        Évaluation de l'entreprise
                    </h2>

                    <p class="mt-1 text-sm text-muted">
                        Répondez aux questions des différentes sections.
                    </p>

                </div>

            </div>


            {{-- =========================================
                LES 8 ÉTAPES DU DIAGNOSTIC
                UNE SEULE STRUCTURE DE NAVIGATION
            ========================================== --}}

            @foreach($business360Steps as $stepIndex => $step)

                <div
                    data-business360-step="{{ $stepIndex }}"
                    @if($stepIndex !== 0) hidden @endif
                >

                    {{-- EN-TÊTE COMMUN À TOUTES LES ÉTAPES --}}

                    <div class="mb-5 rounded-2xl border border-primary/15 bg-primary-light/30 p-4">

                        <p class="text-xs font-bold uppercase tracking-wide text-primary">
                            ÉTAPE {{ $stepIndex + 1 }} SUR {{ count($business360Steps) }}
                        </p>

                        <h3
                            data-step-title
                            class="mt-1 text-lg font-extrabold text-primary-dark"
                        >
                            {{ $step['title'] }}
                        </h3>

                        <p class="mt-1 text-sm leading-5 text-muted">
                            {{ $step['description'] }}
                        </p>

                    </div>


                    {{-- =========================================
                        TYPE 1 : QUESTIONNAIRE DYNAMIQUE
                    ========================================== --}}

                    @if($step['type'] === 'questionnaire')

                        @foreach($sections->whereIn('code', $step['sections']) as $section)

                            <section class="mb-5 overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

                                {{-- En-tête de section --}}

                                <div class="border-b border-border bg-background/70 px-4 py-4 sm:px-5">

                                    <p class="text-xs font-bold uppercase tracking-wider text-primary">
                                        SECTION {{ $section->code }}
                                    </p>

                                    <h3 class="mt-1 text-base font-extrabold text-primary-dark sm:text-lg">
                                        {{ $section->title }}
                                    </h3>

                                    @if($section->description)

                                        <p class="mt-1.5 text-sm leading-5 text-muted">
                                            {{ $section->description }}
                                        </p>

                                    @endif

                                </div>


                                {{-- Questions de la section --}}

                                <div class="space-y-5 p-4 sm:p-5">

                                    @forelse($section->questions as $question)

                                        @php
    $answer = $answers->get($question->id);

    $selectedOptionId = old(
        'answers.' . $question->id,
        $previousAnswers[$question->id] ?? $answer?->question_option_id
    );

    $selectedMultipleIds = old(
        'answers.' . $question->id,
        $answer?->value_json['option_ids'] ?? []
    );

    if (!is_array($selectedMultipleIds)) {
        $selectedMultipleIds = [];
    }

    $otherText = old(
        'answers_other.' . $question->id,
        $previousOtherTexts[$question->id]
            ?? $answer?->value_json['other_text']
            ?? ''
    );

    $textareaValue = old(
        'answers.' . $question->id,
        $previousTextAnswers[$question->id]
            ?? $answer?->value
    );

    $isMultiple = $question->question_type === 'multiple_choice';

    $hasOtherOption = $question->options->contains('code', 'autre');
@endphp


                                        <div class="rounded-xl border border-border/70 bg-white p-3.5 sm:p-4">

                                            {{-- Intitulé de la question --}}

                                            <div class="mb-3">

                                                <p class="text-sm font-bold leading-6 text-text">

                                                    {{ $question->label }}

                                                    @if($question->is_required)

                                                        <span class="text-red-600">*</span>

                                                    @else

                                                        <span class="ml-1 text-xs font-normal text-muted">
                                                            (Facultatif)
                                                        </span>

                                                    @endif

                                                </p>

                                                @if($question->description)

                                                    <p class="mt-1 text-xs leading-5 text-muted sm:text-sm">
                                                        {{ $question->description }}
                                                    </p>

                                                @endif

                                            </div>


                                            {{-- QUESTIONS À CHOIX MULTIPLES --}}

                                            @if($isMultiple)

                                                <input
                                                    type="hidden"
                                                    name="answers_present[{{ $question->id }}]"
                                                    value="1"
                                                >

                                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                                                    @foreach($question->options as $option)

                                                        @if($option->code === 'autre')

                                                            @include('components.questionnaires.other-option', [
                                                                'question' => $question,
                                                                'option' => $option,
                                                                'inputType' => 'checkbox',
                                                                'inputName' => 'answers[' . $question->id . '][]',
                                                                'selected' => in_array(
                                                                    $option->id,
                                                                    $selectedMultipleIds
                                                                ),
                                                                'otherText' => old(
                                                                    'answers_other.' . $question->id,
                                                                    $answer?->value_json['other_text'] ?? ''
                                                                ),
                                                                'choiceClass' => $choiceClass,
                                                                'fieldClass' => $fieldClass,
                                                            ])

                                                        @else

                                                            <label class="{{ $choiceClass }}">

                                                                <input
                                                                    type="checkbox"
                                                                    name="answers[{{ $question->id }}][]"
                                                                    value="{{ $option->id }}"
                                                                    data-question-id="{{ $question->id }}"
                                                                    data-option-code="{{ $option->code }}"
                                                                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-border text-primary focus:ring-primary"
                                                                    @checked(in_array($option->id, $selectedMultipleIds))
                                                                >

                                                                <span class="text-sm leading-5 text-text">
                                                                    {{ $option->label }}
                                                                </span>

                                                            </label>

                                                        @endif

                                                    @endforeach

                                                </div>
                                            
                                                {{-- QUESTIONS OUVERTES --}}

                                            @elseif($question->question_type === 'textarea')

                                                <textarea
                                                    name="answers[{{ $question->id }}]"
                                                    rows="3"
                                                    class="{{ $fieldClass }} resize-y"
                                                    placeholder="Votre réponse..."
                                                >{{ $textareaValue }}</textarea>


                                            {{-- QUESTIONS À CHOIX UNIQUE --}}

                                            @else

                                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                                                    
                                                    @foreach($question->options as $option)

                                                        @if($option->code === 'autre')

                                                            @include('components.questionnaires.other-option', [
                                                                'question' => $question,
                                                                'option' => $option,
                                                                'inputType' => 'radio',
                                                                'inputName' => 'answers[' . $question->id . ']',
                                                                'selected' => (string) $selectedOptionId === (string) $option->id,
                                                                'otherText' => old(
                                                                    'answers_other.' . $question->id,
                                                                    $answer?->value_json['other_text'] ?? ''
                                                                ),
                                                                'choiceClass' => $choiceClass,
                                                            ])

                                                        @else

                                                            <label class="{{ $choiceClass }}">

                                                                <input
                                                                    type="radio"
                                                                    name="answers[{{ $question->id }}]"
                                                                    value="{{ $option->id }}"
                                                                    data-question-id="{{ $question->id }}"
                                                                    data-option-code="{{ $option->code }}"
                                                                    class="mt-0.5 h-4 w-4 shrink-0 border-border text-primary focus:ring-primary"
                                                                    @checked((string) $selectedOptionId === (string) $option->id)
                                                                >

                                                                <span class="text-sm leading-5 text-text">
                                                                    {{ $option->label }}

                                                                    @if($question->score_enabled && $option->numeric_value !== null)
                                                                        <span class="ml-1 text-xs text-muted">
                                                                            ({{ $option->numeric_value }})
                                                                        </span>
                                                                    @endif
                                                                </span>

                                                            </label>

                                                        @endif

                                                    @endforeach


                                                </div>

                                            @endif


                                            {{-- ERREURS DE VALIDATION --}}

                                            @error('answers.' . $question->id)

                                                <p class="mt-2 text-xs font-medium text-red-600">
                                                    {{ $message }}
                                                </p>

                                            @enderror

                                            @error('answers_other.' . $question->id)

                                                <p class="mt-2 text-xs font-medium text-red-600">
                                                    {{ $message }}
                                                </p>

                                            @enderror

                                        </div>

                                    @empty

                                        <p class="rounded-xl border border-dashed border-border bg-background p-4 text-sm text-muted">
                                            Aucune question disponible dans cette section.
                                        </p>

                                    @endforelse

                                </div>

                            </section>

                        @endforeach


                    {{-- =========================================
                        TYPE 2 : INFORMATIONS GÉNÉRALES
                        ÉTAPE 7
                    ========================================== --}}

                    @elseif($step['type'] === 'enterprise')


                        <section class="mb-8 overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

                            {{-- En-tête --}}

                            <div class="border-b border-border bg-background/70 p-4 sm:p-5">

                                <div class="flex items-start gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary text-sm font-extrabold text-white">
                                        02
                                    </div>

                                    <div>

                                        <p class="text-xs font-bold uppercase tracking-wider text-primary">
                                            PARTIE 2
                                        </p>

                                        <h2 class="mt-1 text-lg font-extrabold text-primary-dark sm:text-xl">
                                            Informations générales de l'entreprise
                                        </h2>

                                        <p class="mt-1.5 text-sm leading-5 text-muted">
                                            Ces informations permettent de mieux connaître votre entreprise.
                                            Les champs obligatoires doivent être renseignés avant la validation définitive.
                                        </p>

                                    </div>

                                </div>

                            </div>


                            {{-- Champs de l'entreprise --}}

                            <div class="p-4 sm:p-5">

                                <div class="grid grid-cols-1 gap-x-5 gap-y-4 sm:grid-cols-2">


                                    {{-- IDENTIFICATION DE L'ENTREPRISE --}}

                                    <div class="sm:col-span-2">

                                        <p class="mb-3 border-b border-border pb-2 text-xs font-bold uppercase tracking-wide text-primary">
                                            Identification de l'entreprise
                                        </p>

                                    </div>


                                    {{-- Nom de l'entreprise --}}

                                    <div class="sm:col-span-2">

                                        <label for="name" class="{{ $labelClass }}">
                                            Nom de l'entreprise <span class="text-red-600">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            id="name"
                                            name="name"
                                            value="{{ $entrepriseValue('name') }}"
                                            maxlength="255"
                                            class="{{ $fieldClass }}"
                                        >

                                        @error('name')

                                            <p class="mt-1 text-xs font-medium text-red-600">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>


                                    {{-- Forme juridique --}}

                                    <div>

                                        <label for="legal_form" class="{{ $labelClass }}">
                                            Forme juridique
                                        </label>

                                        <select
                                            id="legal_form"
                                            name="legal_form"
                                            class="{{ $selectClass }}"
                                        >

                                            <option value="">Sélectionner</option>

                                            @foreach([
                                                'Entreprise individuelle',
                                                'SARL',
                                                'Coopérative',
                                                'Association',
                                                'GIE',
                                                'Autre'
                                            ] as $form)

                                                <option
                                                    value="{{ $form }}"
                                                    @selected($entrepriseValue('legal_form') === $form)
                                                >
                                                    {{ $form }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>


                                    {{-- Année de création --}}

                                    <div>

                                        <label for="creation_year" class="{{ $labelClass }}">
                                            Année de création
                                        </label>

                                        <input
                                            type="number"
                                            id="creation_year"
                                            name="creation_year"
                                            min="1900"
                                            max="{{ now()->year }}"
                                            value="{{ $entrepriseValue('creation_year') }}"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- IFU --}}

                                    <div>

                                        <label for="ifu" class="{{ $labelClass }}">
                                            IFU
                                        </label>

                                        <input
                                            type="text"
                                            id="ifu"
                                            name="ifu"
                                            value="{{ $entrepriseValue('ifu') }}"
                                            maxlength="100"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- RCCM --}}

                                    <div>

                                        <label for="rccm" class="{{ $labelClass }}">
                                            RCCM
                                        </label>

                                        <input
                                            type="text"
                                            id="rccm"
                                            name="rccm"
                                            value="{{ $entrepriseValue('rccm') }}"
                                            maxlength="100"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- RESPONSABLE ET CONTACTS --}}

                                    <div class="mt-2 sm:col-span-2">

                                        <p class="mb-3 border-b border-border pb-2 text-xs font-bold uppercase tracking-wide text-primary">
                                            Responsable et coordonnées
                                        </p>

                                    </div>


                                    {{-- Responsable --}}

                                    <div>

                                        <label for="responsible_name" class="{{ $labelClass }}">
                                            Nom du responsable <span class="text-red-600">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            id="responsible_name"
                                            name="responsible_name"
                                            value="{{ $entrepriseValue('responsible_name') }}"
                                            maxlength="255"
                                            class="{{ $fieldClass }}"
                                        >

                                        @error('responsible_name')

                                            <p class="mt-1 text-xs font-medium text-red-600">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>


                                    {{-- Genre du responsable --}}

                                    <div>

                                        <label for="responsible_gender" class="{{ $labelClass }}">
                                            Genre du responsable
                                        </label>

                                        <select
                                            id="responsible_gender"
                                            name="responsible_gender"
                                            class="{{ $selectClass }}"
                                        >

                                            <option value="">Sélectionner</option>

                                            <option value="male" @selected($entrepriseValue('responsible_gender') === 'male')>
                                                Homme
                                            </option>

                                            <option value="female" @selected($entrepriseValue('responsible_gender') === 'female')>
                                                Femme
                                            </option>

                                            <option value="other" @selected($entrepriseValue('responsible_gender') === 'other')>
                                                Autre
                                            </option>

                                            <option value="prefer_not_to_say" @selected($entrepriseValue('responsible_gender') === 'prefer_not_to_say')>
                                                Préfère ne pas répondre
                                            </option>

                                        </select>

                                    </div>


                                    {{-- Téléphone --}}
                                    <div>
                                        <x-phone-input
                                            name="phone"
                                            label="Téléphone"
                                            :value="$entrepriseValue('phone')"
                                            :required="false"
                                            :label-class="$labelClass"
                                            :input-class="$fieldClass"
                                            help=""
                                        />
                                    </div>


                                    {{-- Email --}}

                                    <div>

                                        <label for="email" class="{{ $labelClass }}">
                                            Adresse e-mail
                                        </label>

                                        <input
                                            type="email"
                                            id="email"
                                            name="email"
                                            value="{{ $entrepriseValue('email') }}"
                                            maxlength="255"
                                            class="{{ $fieldClass }}"
                                        >

                                        @error('email')

                                            <p class="mt-1 text-xs font-medium text-red-600">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>


                                    {{-- LOCALISATION --}}

                                    <div class="mt-2 sm:col-span-2">

                                        <p class="mb-3 border-b border-border pb-2 text-xs font-bold uppercase tracking-wide text-primary">
                                            Localisation de l'entreprise
                                        </p>

                                    </div>


                                    {{-- Commune --}}

                                    <div>

                                        <label for="commune" class="{{ $labelClass }}">
                                            Commune
                                        </label>

                                        <input
                                            type="text"
                                            id="commune"
                                            name="commune"
                                            value="{{ $entrepriseValue('commune') }}"
                                            maxlength="255"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- Département --}}

                                    <div>

                                        <label for="department" class="{{ $labelClass }}">
                                            Département
                                        </label>

                                        <input
                                            type="text"
                                            id="department"
                                            name="department"
                                            value="{{ $entrepriseValue('department') }}"
                                            maxlength="255"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- ACTIVITÉ ET SECTEUR --}}

                                    <div class="mt-2 sm:col-span-2">

                                        <p class="mb-3 border-b border-border pb-2 text-xs font-bold uppercase tracking-wide text-primary">
                                            Activité et secteur d'intervention
                                        </p>

                                    </div>


                                    {{-- Secteur principal --}}

                                    <div>

                                        <label for="main_sector" class="{{ $labelClass }}">
                                            Secteur principal d'activité
                                        </label>

                                        <select
                                            id="main_sector"
                                            name="main_sector"
                                            class="{{ $selectClass }}"
                                        >

                                            <option value="">Sélectionner</option>

                                            @foreach([
                                                'Agriculture',
                                                'Transformation',
                                                'Commerce',
                                                'Services',
                                                'Artisanat',
                                                'Numérique',
                                                'Industrie',
                                                'Autre'
                                            ] as $sector)

                                                <option
                                                    value="{{ $sector }}"
                                                    @selected($entrepriseValue('main_sector') === $sector)
                                                >
                                                    {{ $sector }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>


                                    {{-- Activité principale --}}

                                    <div>

                                        <label for="main_activity" class="{{ $labelClass }}">
                                            Activité principale
                                        </label>

                                        <input
                                            type="text"
                                            id="main_activity"
                                            name="main_activity"
                                            value="{{ $entrepriseValue('main_activity') }}"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- DONNÉES ÉCONOMIQUES ET EMPLOI --}}

                                    <div class="mt-2 sm:col-span-2">

                                        <p class="mb-3 border-b border-border pb-2 text-xs font-bold uppercase tracking-wide text-primary">
                                            Données économiques et emploi
                                        </p>

                                    </div>


                                    {{-- Nombre d'employés --}}

                                    <div>

                                        <label for="employee_count" class="{{ $labelClass }}">
                                            Nombre total d'employés <span class="text-red-600">*</span>
                                        </label>

                                        <input
                                            type="number"
                                            id="employee_count"
                                            name="employee_count"
                                            min="0"
                                            value="{{ $entrepriseValue('employee_count') }}"
                                            class="{{ $fieldClass }}"
                                        >

                                        @error('employee_count')

                                            <p class="mt-1 text-xs font-medium text-red-600">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>


                                    {{-- Femmes --}}

                                    <div>

                                        <label for="women_count" class="{{ $labelClass }}">
                                            Nombre de femmes employées <span class="text-red-600">*</span>
                                        </label>

                                        <input
                                            type="number"
                                            id="women_count"
                                            name="women_count"
                                            min="0"
                                            value="{{ $entrepriseValue('women_count') }}"
                                            class="{{ $fieldClass }}"
                                        >

                                        @error('women_count')

                                            <p class="mt-1 text-xs font-medium text-red-600">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>


                                    {{-- Jeunes --}}

                                    <div>

                                        <label for="young_count" class="{{ $labelClass }}">
                                            Nombre de jeunes employés de moins de 35 ans <span class="text-red-600">*</span>
                                        </label>

                                        <input
                                            type="number"
                                            id="young_count"
                                            name="young_count"
                                            min="0"
                                            value="{{ $entrepriseValue('young_count') }}"
                                            class="{{ $fieldClass }}"
                                        >

                                        @error('young_count')

                                            <p class="mt-1 text-xs font-medium text-red-600">
                                                {{ $message }}
                                            </p>

                                        @enderror

                                    </div>


                                    {{-- Chiffre d'affaires --}}

                                    <div>

                                        <label for="annual_revenue" class="{{ $labelClass }}">
                                            Chiffre d'affaires annuel
                                        </label>

                                        <input
                                            type="number"
                                            id="annual_revenue"
                                            name="annual_revenue"
                                            min="0"
                                            step="0.01"
                                            value="{{ $entrepriseValue('annual_revenue') }}"
                                            class="{{ $fieldClass }}"
                                        >

                                    </div>


                                    {{-- Marché principal --}}

                                    <div>

                                        <label for="main_market" class="{{ $labelClass }}">
                                            Marché principal
                                        </label>

                                        <select
                                            id="main_market"
                                            name="main_market"
                                            class="{{ $selectClass }}"
                                        >

                                            <option value="">Sélectionner</option>

                                            @foreach([
                                                'Local',
                                                'National',
                                                'Régional',
                                                'International'
                                            ] as $market)

                                                <option
                                                    value="{{ $market }}"
                                                    @selected($entrepriseValue('main_market') === $market)
                                                >
                                                    {{ $market }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                </div>

                            </div>


                            {{-- =========================================
                                ACTIONS FINALES
                            ========================================== --}}

                            <div class="rounded-2xl border border-border bg-white p-4 shadow-sm sm:p-5">

                                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    {{-- Enregistrer et quitter --}}

                                    <button
                                        type="submit"
                                        formaction="{{ route('coach.diagnostics.business360.save-exit', ['beneficiary' => $beneficiary->id]) }}"
                                        formmethod="POST"
                                        formnovalidate
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-text transition hover:border-primary/40 hover:bg-background sm:w-auto"
                                    >

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M5 13l4 4L19 7"/>
                                        </svg>

                                        Enregistrer et quitter

                                    </button>


                                    {{-- Validation définitive --}}

                                    <button
                                        type="submit"
                                        id="business360-submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/30 focus:ring-offset-2 sm:w-auto"
                                    >

                                        Valider définitivement le diagnostic

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7"/>
                                        </svg>

                                    </button>

                                </div>


                                <div class="mt-4 flex items-start gap-2 border-t border-border pt-3">

                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z"/>
                                    </svg>

                                    <p class="text-xs leading-5 text-muted">
                                        La validation définitive termine cette évaluation et génère les résultats
du diagnostic. Les réponses ne pourront ensuite plus être modifiées.
                                    </p>

                                </div>

                            </div>

                        </section>


                    @endif

                </div>

            @endforeach

        </div>


        {{-- =========================================
            NAVIGATION ENTRE LES ÉTAPES
        ========================================== --}}

        <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-border bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">

            {{-- Étape précédente --}}

            <button
                type="button"
                id="business360-previous"
                hidden
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-text transition hover:border-primary/40 hover:bg-background sm:w-auto"
            >

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7"/>
                </svg>

                Étape précédente

            </button>


            {{-- Enregistrer et quitter : disponible avant la dernière étape --}}

            <button
                type="submit"
                formaction="{{ route('coach.diagnostics.business360.save-exit', ['beneficiary' => $beneficiary->id]) }}"
                formmethod="POST"
                formnovalidate
                id="business360-save-exit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-text transition hover:border-primary/40 hover:bg-background sm:w-auto"
            >

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M5 13l4 4L19 7"/>
                </svg>

                Enregistrer et quitter

            </button>


            {{-- Étape suivante --}}

            <button
                type="button"
                id="business360-next"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/30 focus:ring-offset-2 sm:w-auto"
            >

                Étape suivante

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5l7 7-7 7"/>
                </svg>

            </button>

        </div>

    </form>

</div>


{{-- =========================================
     JAVASCRIPT : GESTION DES CHAMPS AUTRE
     ET NAVIGATION MULTI-ÉTAPES
========================================= --}}


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * =========================================
     * 1. GESTION DES CHAMPS AUTRE
     * =========================================
     */

    document.querySelectorAll('input[data-option-code="autre"]').forEach(function (checkbox) {

        function updateOtherField() {

            const questionId = checkbox.dataset.questionId;

            const otherField = document.getElementById('other-field-' + questionId);

            if (!otherField) {
                return;
            }

            otherField.classList.toggle('hidden', !checkbox.checked);

        }

        checkbox.addEventListener('change', updateOtherField);

        updateOtherField();

    });



/*
 * GESTION DU CHAMP AUTRE
 */

function updateOtherField(questionId) {

    const inputs = document.querySelectorAll(
        'input[data-question-id]'
    );

    const otherInput = Array.from(inputs).find(input =>
        input.dataset.questionId === String(questionId)
        && input.dataset.optionCode === 'autre'
    );

    const otherField = document.getElementById(
        'other-field-' + questionId
    );

    if (!otherInput || !otherField) {
        return;
    }

    const isSelected = otherInput.checked;

    otherField.classList.toggle('hidden', !isSelected);

    const precisionInput = otherField.querySelector(
        'input[name^="answers_other"]'
    );

    if (precisionInput && !isSelected) {
        precisionInput.value = '';
    }

    if (precisionInput) {
        precisionInput.required = false;
    }
}

// Initialisation des champs Autre
document.querySelectorAll('input[data-option-code="autre"]')
    .forEach(input => {
        updateOtherField(input.dataset.questionId);
    });

    // Détection des changements sur les réponses
    document.addEventListener('change', function(event) {

        const input = event.target;

        if (
            !input.matches('input[data-question-id]')
        ) {
            return;
        }

        updateOtherField(input.dataset.questionId);

    });



    /*
     * =========================================
     * 2. NAVIGATION MULTI-ÉTAPES
     * =========================================
     */

    const steps = Array.from(
        document.querySelectorAll('[data-business360-step]')
    );

    const previousButton = document.getElementById('business360-previous');

    const nextButton = document.getElementById('business360-next');

    const saveExitButton = document.getElementById('business360-save-exit');

    const submitButton = document.getElementById('business360-submit');

    const progressBar = document.getElementById('business360-progress');

    const stepTitle = document.getElementById('business360-step-title');

    const stepCounter = document.getElementById('business360-step-counter');

    const indicators = document.querySelectorAll('[data-business360-indicator]');


    /*
     * Récupération des titres des étapes.
     */

    const stepTitles = steps.map(function (step) {

        return step.querySelector('[data-step-title]')?.textContent.trim() ?? '';

    });


    /*
     * Vérification des éléments nécessaires.
     */

if (
    !steps.length ||
    !previousButton ||
    !nextButton ||
    !saveExitButton ||
    !submitButton ||
    !progressBar ||
    !stepTitle ||
    !stepCounter
) {
    console.error('Business 360 : un ou plusieurs éléments de navigation sont introuvables.');
    return;
}


    /*
     * Vérification de la structure des étapes.
     */

    if (steps.length !== 7) {

        console.error(
            'Business 360 : 7 étapes étaient attendues, mais ' +
            steps.length +
            ' étapes ont été trouvées.'
        );

        return;

    }


    /*
     * La dernière étape est celle des informations
     * générales de l'entreprise.
     */

    const lastStepIndex = steps.length - 1;

    let currentStep = 0;


    /*
     * =========================================
     * 3. AFFICHAGE D'UNE ÉTAPE
     * =========================================
     */

    function displayStep(index) {

        if (index < 0 || index >= steps.length) {
            return;
        }

        currentStep = index;


        /*
         * Afficher uniquement l'étape active.
         * Les autres champs restent dans le DOM
         * et ne sont jamais désactivés.
         */

        steps.forEach(function (step, stepIndex) {

            step.hidden = stepIndex !== currentStep;

        });


        /*
         * Mise à jour du titre et du compteur.
         */

        stepTitle.textContent =
            'Étape ' + (currentStep + 1) + ' — ' + stepTitles[currentStep];

        stepCounter.textContent =
            (currentStep + 1) + ' / ' + steps.length;


        /*
         * Mise à jour de la barre de progression.
         */

        const progress = ((currentStep + 1) / steps.length) * 100;

        progressBar.style.width = progress + '%';


        /*
         * Mise à jour des indicateurs.
         */

        indicators.forEach(function (indicator, indicatorIndex) {

            indicator.classList.toggle(
                'bg-primary',
                indicatorIndex <= currentStep
            );

            indicator.classList.toggle(
                'bg-border',
                indicatorIndex > currentStep
            );

        });


        /*
         * Gestion du bouton Précédent.
         */

        previousButton.hidden = currentStep === 0;


        /*
         * Gestion du bouton Suivant.
         */

        nextButton.hidden = currentStep === lastStepIndex;


        /*
         * Gestion du bouton Enregistrer et quitter.
         * Il reste disponible sur les étapes du questionnaire,
         * mais est masqué à la dernière étape où les actions
         * finales sont directement intégrées.
         */

        saveExitButton.hidden = currentStep === lastStepIndex;


        /*
         * Gestion de la validation définitive.
         * Le bouton se trouve dans la section entreprise.
         */

        if (submitButton) {
    submitButton.hidden = currentStep !== lastStepIndex;
}


        /*
         * Revenir en haut du formulaire après navigation.
         */

        document.getElementById('business360-form').scrollIntoView({

            behavior: 'smooth',

            block: 'start'

        });

    }


    /*
     * =========================================
     * 4. ÉTAPE PRÉCÉDENTE
     * =========================================
     */

    previousButton.addEventListener('click', function () {

        if (currentStep > 0) {

            displayStep(currentStep - 1);

        }

    });


    /*
     * =========================================
     * 5. ÉTAPE SUIVANTE
     * =========================================
     */

    nextButton.addEventListener('click', function () {

        if (currentStep < lastStepIndex) {

            displayStep(currentStep + 1);

        }

    });


    /*
     * =========================================
     * 6. INITIALISATION
     * =========================================
     */

    displayStep(0);

});
</script>


@endsection
