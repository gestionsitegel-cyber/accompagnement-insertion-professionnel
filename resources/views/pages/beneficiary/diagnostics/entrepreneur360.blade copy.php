
@extends('layouts.public')

@section('title', 'Diagnostic Entrepreneur 360°')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-12">

    {{-- En-tête --}}
    <div class="mb-10">
        <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-blue-700">
            Diagnostic entrepreneurial
        </p>

        <h1 class="text-3xl font-bold text-gray-900">
            Diagnostic Entrepreneur 360°
        </h1>

        <p class="mt-3 text-gray-600">
            Ce questionnaire permet d'évaluer les différentes dimensions
            de votre entreprise et d'identifier ses besoins d'accompagnement.
        </p>

        <div class="mt-5 rounded-lg border border-blue-100 bg-blue-50 p-4 text-sm text-blue-900">
            Prenez le temps de répondre à chaque question.
            Vos réponses ne sont enregistrées que lorsque vous cliquez sur
            « Enregistrer et quitter » ou « Valider définitivement ».
        </div>
    </div>

    {{-- Formulaire global --}}
    <form
        id="business360-form"
        method="POST"
        action="{{ route('diagnostic.entrepreneur360.submit') }}"
    >
        @csrf

        <input
            type="hidden"
            name="questionnaire_session_id"
            value="{{ $questionnaireSession->id }}"
        >

        {{-- ============================================ --}}
        {{-- PARTIE 1 : QUESTIONNAIRE DYNAMIQUE --}}
        {{-- ============================================ --}}

        <div class="mb-12">
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-gray-900">
                    Partie 1 — Évaluation de l'entreprise
                </h2>

                <p class="mt-2 text-sm text-gray-600">
                    Répondez aux questions des différentes sections.
                </p>
            </div>

            @foreach($sections as $section)
                <section class="mb-8 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-6 border-b border-gray-100 pb-4">
                        <p class="text-sm font-semibold text-blue-700">
                            SECTION {{ $section->code }}
                        </p>

                        <h3 class="mt-1 text-xl font-bold text-gray-900">
                            {{ $section->title }}
                        </h3>

                        @if($section->description)
                            <p class="mt-2 text-sm text-gray-600">
                                {{ $section->description }}
                            </p>
                        @endif
                    </div>

                    @forelse($section->questions as $question)

                        @php
                            $answer = $answers->get($question->id);

                            $selectedOptionId = old(
                                'answers.' . $question->id,
                                $answer?->question_option_id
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
                                $answer?->value_json['other_text'] ?? ''
                            );

                            $textareaValue = old(
                                'answers.' . $question->id,
                                $answer?->value
                            );

                            $isMultiple = $question->question_type === 'multiple_choice';

                            $hasOtherOption = $question->options->contains('code', 'autre');

                            $otherSelected = $question->options
                                ->whereIn('id', $selectedMultipleIds)
                                ->contains('code', 'autre');
                        @endphp

                        <div class="mb-8 last:mb-0">

                            <div class="mb-3">
                                <p class="font-semibold text-gray-900">
                                    {{ $question->label }}

                                    @if($question->is_required)
                                        <span class="text-red-600">*</span>
                                    @else
                                        <span class="text-xs font-normal text-gray-500">
                                            (Facultatif)
                                        </span>
                                    @endif
                                </p>

                                @if($question->description)
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $question->description }}
                                    </p>
                                @endif
                            </div>

                            {{-- Questions à choix multiples --}}
                            @if($isMultiple)

                                <input
                                    type="hidden"
                                    name="answers_present[{{ $question->id }}]"
                                    value="1"
                                >

                                <div class="space-y-3">
                                    @foreach($question->options as $option)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-blue-300 hover:bg-blue-50">

                                            <input
                                                type="checkbox"
                                                name="answers[{{ $question->id }}][]"
                                                value="{{ $option->id }}"
                                                data-question-id="{{ $question->id }}"
                                                data-option-code="{{ $option->code }}"
                                                class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-700 focus:ring-blue-600"
                                                @checked(in_array($option->id, $selectedMultipleIds))
                                            >

                                            <span class="text-sm text-gray-800">
                                                {{ $option->label }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>

                                {{-- Champ complémentaire Autre --}}
                                @if($hasOtherOption)
                                    <div
                                        id="other-field-{{ $question->id }}"
                                        class="{{ $otherSelected ? '' : 'hidden' }} mt-4"
                                    >
                                        <label
                                            for="answers_other_{{ $question->id }}"
                                            class="mb-2 block text-sm font-medium text-gray-700"
                                        >
                                            Précisez votre réponse :
                                        </label>

                                        <input
                                            type="text"
                                            id="answers_other_{{ $question->id }}"
                                            name="answers_other[{{ $question->id }}]"
                                            value="{{ $otherText }}"
                                            maxlength="1000"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                            placeholder="Précisez ici..."
                                        >
                                    </div>
                                @endif

                            {{-- Questions ouvertes --}}
                            @elseif($question->question_type === 'textarea')

                                <textarea
                                    name="answers[{{ $question->id }}]"
                                    rows="4"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                    placeholder="Votre réponse..."
                                >{{ $textareaValue }}</textarea>

                            {{-- Questions à choix unique --}}
                            @else

                                <div class="space-y-3">
                                    @foreach($question->options as $option)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-blue-300 hover:bg-blue-50">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="{{ $option->id }}"
                                                class="mt-1 h-4 w-4 border-gray-300 text-blue-700 focus:ring-blue-600"
                                                @checked((string) $selectedOptionId === (string) $option->id)
                                            >

                                            <span class="text-sm text-gray-800">
                                                {{ $option->label }}

                                                @if($question->score_enabled && $option->numeric_value !== null)
                                                    <span class="ml-1 text-xs text-gray-500">
                                                        ({{ $option->numeric_value }})
                                                    </span>
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>

                            @endif

                            {{-- Erreurs de validation --}}
                            @error('answers.' . $question->id)
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            @error('answers_other.' . $question->id)
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    @empty
                        <p class="text-sm text-gray-500">
                            Aucune question disponible dans cette section.
                        </p>
                    @endforelse

                </section>
            @endforeach
        </div>


        {{-- ============================================ --}}
        {{-- PARTIE 2 : INFORMATIONS GÉNÉRALES ENTREPRISE --}}
        {{-- ============================================ --}}

        <section class="mb-10 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">

            <div class="mb-7 border-b border-gray-100 pb-4">
                <p class="text-sm font-semibold text-blue-700">
                    PARTIE 2
                </p>

                <h2 class="mt-1 text-2xl font-bold text-gray-900">
                    Informations générales de l'entreprise
                </h2>

                <p class="mt-2 text-sm text-gray-600">
                    Ces informations permettent de mieux connaître votre entreprise.
                    Les champs obligatoires doivent être renseignés avant la validation définitive.
                </p>
            </div>

            @php
                $entrepriseValue = function ($field, $default = '') use ($entreprise) {
                    return old(
                        $field,
                        $entreprise?->{$field} ?? $default
                    );
                };
            @endphp

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                {{-- Nom de l'entreprise --}}
                <div class="sm:col-span-2">
                    <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                        Nom de l'entreprise <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ $entrepriseValue('name') }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Responsable --}}
                <div>
                    <label for="responsible_name" class="mb-2 block text-sm font-medium text-gray-700">
                        Nom du responsable <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="responsible_name"
                        name="responsible_name"
                        value="{{ $entrepriseValue('responsible_name') }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('responsible_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Genre du responsable --}}
                <div>
                    <label for="responsible_gender" class="mb-2 block text-sm font-medium text-gray-700">
                        Genre du responsable
                    </label>

                    <select
                        id="responsible_gender"
                        name="responsible_gender"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Sélectionner</option>
                        <option value="male" @selected($entrepriseValue('responsible_gender') === 'male')>Homme</option>
                        <option value="female" @selected($entrepriseValue('responsible_gender') === 'female')>Femme</option>
                        <option value="other" @selected($entrepriseValue('responsible_gender') === 'other')>Autre</option>
                        <option value="prefer_not_to_say" @selected($entrepriseValue('responsible_gender') === 'prefer_not_to_say')>Préfère ne pas répondre</option>
                    </select>
                </div>

                {{-- Téléphone --}}
                <div>
                    <label for="phone" class="mb-2 block text-sm font-medium text-gray-700">
                        Téléphone
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ $entrepriseValue('phone') }}"
                        maxlength="30"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                        Adresse e-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ $entrepriseValue('email') }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Commune --}}
                <div>
                    <label for="commune" class="mb-2 block text-sm font-medium text-gray-700">
                        Commune
                    </label>

                    <input
                        type="text"
                        id="commune"
                        name="commune"
                        value="{{ $entrepriseValue('commune') }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Département --}}
                <div>
                    <label for="department" class="mb-2 block text-sm font-medium text-gray-700">
                        Département
                    </label>

                    <input
                        type="text"
                        id="department"
                        name="department"
                        value="{{ $entrepriseValue('department') }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Année de création --}}
                <div>
                    <label for="creation_year" class="mb-2 block text-sm font-medium text-gray-700">
                        Année de création
                    </label>

                    <input
                        type="number"
                        id="creation_year"
                        name="creation_year"
                        min="1900"
                        max="{{ now()->year }}"
                        value="{{ $entrepriseValue('creation_year') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Forme juridique --}}
                <div>
                    <label for="legal_form" class="mb-2 block text-sm font-medium text-gray-700">
                        Forme juridique
                    </label>

                    <select
                        id="legal_form"
                        name="legal_form"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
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
                            <option value="{{ $form }}" @selected($entrepriseValue('legal_form') === $form)>
                                {{ $form }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- IFU --}}
                <div>
                    <label for="ifu" class="mb-2 block text-sm font-medium text-gray-700">
                        IFU
                    </label>

                    <input
                        type="text"
                        id="ifu"
                        name="ifu"
                        value="{{ $entrepriseValue('ifu') }}"
                        maxlength="100"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- RCCM --}}
                <div>
                    <label for="rccm" class="mb-2 block text-sm font-medium text-gray-700">
                        RCCM
                    </label>

                    <input
                        type="text"
                        id="rccm"
                        name="rccm"
                        value="{{ $entrepriseValue('rccm') }}"
                        maxlength="100"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Secteur principal --}}
                <div>
                    <label for="main_sector" class="mb-2 block text-sm font-medium text-gray-700">
                        Secteur principal d'activité
                    </label>

                    <select
                        id="main_sector"
                        name="main_sector"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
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
                            <option value="{{ $sector }}" @selected($entrepriseValue('main_sector') === $sector)>
                                {{ $sector }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Activité principale --}}
                <div>
                    <label for="main_activity" class="mb-2 block text-sm font-medium text-gray-700">
                        Activité principale
                    </label>

                    <input
                        type="text"
                        id="main_activity"
                        name="main_activity"
                        value="{{ $entrepriseValue('main_activity') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Nombre d'employés --}}
                <div>
                    <label for="employee_count" class="mb-2 block text-sm font-medium text-gray-700">
                        Nombre total d'employés <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="employee_count"
                        name="employee_count"
                        min="0"
                        value="{{ $entrepriseValue('employee_count') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('employee_count')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Femmes --}}
                <div>
                    <label for="women_count" class="mb-2 block text-sm font-medium text-gray-700">
                        Nombre de femmes employées <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="women_count"
                        name="women_count"
                        min="0"
                        value="{{ $entrepriseValue('women_count') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('women_count')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jeunes --}}
                <div>
                    <label for="young_count" class="mb-2 block text-sm font-medium text-gray-700">
                        Nombre de jeunes employés de moins de 35 ans <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="young_count"
                        name="young_count"
                        min="0"
                        value="{{ $entrepriseValue('young_count') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('young_count')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Chiffre d'affaires --}}
                <div>
                    <label for="annual_revenue" class="mb-2 block text-sm font-medium text-gray-700">
                        Chiffre d'affaires annuel
                    </label>

                    <input
                        type="number"
                        id="annual_revenue"
                        name="annual_revenue"
                        min="0"
                        step="0.01"
                        value="{{ $entrepriseValue('annual_revenue') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Marché principal --}}
                <div>
                    <label for="main_market" class="mb-2 block text-sm font-medium text-gray-700">
                        Marché principal
                    </label>

                    <select
                        id="main_market"
                        name="main_market"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Sélectionner</option>

                        @foreach([
                            'Local',
                            'National',
                            'Régional',
                            'International'
                        ] as $market)
                            <option value="{{ $market }}" @selected($entrepriseValue('main_market') === $market)>
                                {{ $market }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

        </section>


        {{-- ============================================ --}}
        {{-- ACTIONS FINALES --}}
        {{-- ============================================ --}}

        <div class="flex flex-col-reverse gap-4 border-t border-gray-200 pt-7 sm:flex-row sm:items-center sm:justify-between">

            <button
                type="submit"
                formaction="{{ route('diagnostic.entrepreneur360.save-exit') }}"
                formmethod="POST"
                formnovalidate
                class="rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
            >
                Enregistrer et quitter
            </button>

            <button
                type="submit"
                class="rounded-lg bg-blue-700 px-7 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Valider définitivement le diagnostic
            </button>

        </div>

        <p class="mt-4 text-center text-xs text-gray-500">
            La validation définitive clôture ce diagnostic et génère votre résultat.
            Il ne pourra ensuite plus être modifié.
        </p>

    </form>
</div>


{{-- ============================================ --}}
{{-- JAVASCRIPT : GESTION DES CHAMPS AUTRE --}}
{{-- ============================================ --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * Affichage ou masquage du champ complémentaire
     * lorsqu'une option "Autre" est sélectionnée.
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

});
</script>
@endsection
