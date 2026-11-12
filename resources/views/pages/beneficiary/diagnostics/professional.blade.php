
@extends('layouts.public')

@section('title', 'Diagnostic professionnel')

@section('content')

<div class="min-h-[calc(100vh-80px)] bg-background px-4 py-3 sm:px-6 sm:py-4">

    <div class="mx-auto max-w-4xl">

        {{-- EN-TÊTE --}}

        <div class="mb-3">

            <h1 class="text-2xl font-extrabold tracking-tight text-text sm:text-3xl lg:text-4xl">
                Formulaire de diagnostic professionnel
            </h1>

            <p class="mt-1 max-w-2xl text-sm leading-5 text-muted sm:text-base">
                Ce formulaire nous permettra de mieux connaître votre profil,
                vos compétences et vos besoins d'accompagnement.
            </p>

        </div>

        {{-- MESSAGES D'ERREUR ET DE CONFIRMATION --}}

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                <p class="mb-2 font-semibold">
                    Certaines informations nécessitent une correction :
                </p>

                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- FORMULAIRE --}}

        <form
            id="professionalDiagnosticForm"
            method="POST"
            action="{{ route('diagnostic.professional.submit') }}"
            enctype="multipart/form-data"
            class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm"
        >
            <div class="h-1 bg-primary"></div>

            <div class="p-3 sm:p-4 lg:p-5">

                @csrf

                <input
                    type="hidden"
                    name="questionnaire_session_id"
                    value="{{ $questionnaireSession->id }}"
                >

                {{-- INDICATEUR DE PROGRESSION --}}

                <div class="mb-4 rounded-xl border border-border bg-background p-2.5 sm:p-3">

                    <div class="mb-2 flex items-center justify-between gap-3">

                        <span class="text-xs font-bold text-text sm:text-sm">
                            Progression du formulaire
                        </span>

                        <span id="stepCounter" class="text-xs font-bold text-primary-dark sm:text-sm">
                            Étape 1 sur 5
                        </span>

                    </div>

                    <div class="h-1.5 overflow-hidden rounded-full bg-border">

                        <div
                            id="progressBar"
                            class="h-full rounded-full bg-primary transition-all duration-300"
                            style="width: 20%"
                        ></div>

                    </div>

<div class="mt-2 grid grid-cols-5 gap-2">

    @for ($i = 1; $i <= 5; $i++)

        <button
            type="button"
            class="step-indicator rounded-xl border border-primary/20 bg-primary px-3 py-1.5 text-xs font-semibold text-primary-dark transition hover:border-primary hover:bg-primary/10"
            data-step="{{ $i }}"
        >
            {{ $i }}
        </button>

    @endfor

</div>

                </div>

                @php
                    $answers = $answers ?? collect();
                    $sectionsByCode = $sections->keyBy('code');

                    $stepDefinitions = [
                        1 => [
                            'code' => 'P1',
                            'title' => 'Informations générales et état civil',
                            'description' => 'Commençons par vos informations personnelles.',
                        ],
                        2 => [
                            'code' => 'P2',
                            'title' => 'Formation et niveau académique',
                            'description' => 'Présentez votre parcours de formation.',
                        ],
                        3 => [
                            'code' => 'P3',
                            'title' => 'Situation professionnelle et disponibilité',
                            'description' => 'Parlez-nous de votre situation actuelle et de vos disponibilités.',
                        ],
                        4 => [
                            'code' => 'P4',
                            'title' => 'Expériences et compétences métiers',
                            'description' => 'Présentez vos expériences et vos compétences pratiques.',
                        ],
                        5 => [
                            'code' => 'P5',
                            'title' => 'Besoins et projet professionnel',
                            'description' => 'Précisez vos objectifs et vos besoins d’accompagnement.',
                        ],
                    ];
                @endphp

                @foreach ($stepDefinitions as $stepNumber => $definition)

                    @php
                        $section = $sectionsByCode->get($definition['code']);
                    @endphp

                    <section
                        class="diagnostic-step {{ $stepNumber === 1 ? '' : 'hidden' }}"
                        data-step="{{ $stepNumber }}"
                    >

                        {{-- TITRE DE L'ÉTAPE --}}

                        <div class="mb-3 border-b border-border pb-2">

                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-primary-dark">
                                ÉTAPE {{ $stepNumber }} / 5
                            </p>

                            <h2 class="text-lg font-extrabold leading-snug text-text sm:text-xl">
                                {{ $definition['title'] }}
                            </h2>

                            <p class="mt-1 text-xs leading-5 text-muted sm:text-sm">
                                {{ $definition['description'] }}
                            </p>

                        </div>

                        @if ($section)

                            @foreach ($section->questions as $question)

                                @php
                                    $answer = $answers->get($question->id);
                                    $selectedOptionId = $answer?->question_option_id;

                                    $selectedOptionIds = $answer?->value_json['option_ids'] ?? [];

                                    $questionCode = $question->code;
                                    $isDepartment = $questionCode === 'PRO_1_7_DEPARTMENT';
                                    $isCommune = $questionCode === 'PRO_1_7_COMMUNE';
                                    $isCvQuestion = $questionCode === 'PRO_4_3';

                                    $selectedOptionCode = $answer?->option?->code;
                                    $showCv = $isCvQuestion && $selectedOptionCode === 'oui';
                                @endphp

                                <div
                                    class="question-field mb-6"
                                    data-question-code="{{ $questionCode }}"
                                    data-question-id="{{ $question->id }}"
                                >

                                    {{-- LIBELLÉ DE LA QUESTION --}}

                                    <label class="mb-2 block text-sm font-bold leading-6 text-text">
                                        {{ $question->label }}

                                        @if ($question->is_required)
                                            <span class="text-red-600">*</span>
                                        @endif
                                    </label>

                                    @if ($question->description)
                                        <p class="mb-3 text-xs leading-5 text-muted sm:text-sm">
                                            {{ $question->description }}
                                        </p>
                                    @endif

                                    <input
                                        type="hidden"
                                        name="answers_present[{{ $question->id }}]"
                                        value="1"
                                    >

                                    @if ($question->question_type === 'text')

                                        <input
                                            type="text"
                                            name="answers[{{ $question->id }}]"
                                            value="{{ old('answers.'.$question->id, $answer?->value) }}"
                                            class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                                            @required($question->is_required)
                                        >

                                    @elseif ($question->question_type === 'date')

                                        <input
                                            type="date"
                                            name="answers[{{ $question->id }}]"
                                            value="{{ old('answers.'.$question->id, $answer?->value) }}"
                                            class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                                            @required($question->is_required)
                                        >

                                    @elseif ($question->question_type === 'number')

                                        <input
                                            type="number"
                                            name="answers[{{ $question->id }}]"
                                            min="0"
                                            value="{{ old('answers.'.$question->id, $answer?->value ?? $answer?->numeric_value) }}"
                                            class="w-full rounded-xl border border-border bg-white px-4 py-2.5 text-sm text-text outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/10"
                                            @required($question->is_required)
                                        >

                                    @elseif ($question->question_type === 'textarea')

                                        <textarea
                                            name="answers[{{ $question->id }}]"
                                            rows="4"
                                            class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm leading-6 text-text outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10"
                                            @required($question->is_required)
                                        >{{ old('answers.'.$question->id, $answer?->value) }}</textarea>

                                    @elseif ($question->question_type === 'single_choice')

                                        {{-- CHOIX SIMPLES : CARTES DEUX PAR DEUX --}}

                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                            @foreach ($question->options as $option)

                                                @php
                                                    $isSelected = (string) old(
                                                        'answers.'.$question->id,
                                                        $selectedOptionId
                                                    ) === (string) $option->id;

                                                    $optionDepartment = $option->metadata['department'] ?? null;
                                                @endphp

                                                <label
                                                    class="flex h-full cursor-pointer items-start gap-3 rounded-xl border border-border bg-white p-3 transition duration-200 hover:border-primary hover:bg-background has-[:checked]:border-primary has-[:checked]:bg-primary-light has-[:checked]:shadow-sm sm:p-4"
                                                    @if ($isCommune)
                                                        data-department="{{ $optionDepartment }}"
                                                    @endif
                                                >

                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $question->id }}]"
                                                        value="{{ $option->id }}"
                                                        class="mt-1 h-4 w-4 shrink-0 accent-primary"
                                                        @checked($isSelected)
                                                        @required($question->is_required)
                                                        @if ($isDepartment)
                                                            data-department-choice="{{ $option->code }}"
                                                        @endif
                                                        @if ($isCvQuestion)
                                                            data-cv-choice="{{ $option->code }}"
                                                        @endif
                                                    >

                                                    <span class="text-sm font-medium leading-6 text-slate-700">
                                                        {{ $option->label }}
                                                    </span>

                                                </label>

                                            @endforeach

                                        </div>

                                        @if ($isCommune)

                                            <p class="mt-2 text-xs leading-5 text-muted">
                                                Les communes proposées dépendent du département sélectionné.
                                            </p>

                                        @endif

                                        @if ($isCvQuestion)

                                            <div
                                                id="cvUploadContainer"
                                                class="{{ $showCv ? '' : 'hidden' }} mt-4 rounded-xl border border-primary/20 bg-primary-light p-4"
                                            >

                                                <label class="mb-2 block text-sm font-bold text-text">
                                                    Joindre votre CV (facultatif)
                                                </label>

                                                <p class="mb-3 text-xs leading-5 text-muted">
                                                    Formats acceptés : PDF, JPG, JPEG ou PNG.
                                                </p>

                                                <input
                                                    type="file"
                                                    name="cv_file"
                                                    accept=".pdf,.jpg,.jpeg,.png"
                                                    class="block w-full text-sm text-slate-700"
                                                >

                                                @if (!empty($documents) && $documents->isNotEmpty())

                                                    <div class="mt-3 text-sm text-muted">

                                                        <p class="font-semibold">
                                                            Document(s) déjà transmis :
                                                        </p>

                                                        @foreach ($documents as $document)
                                                            <p>{{ $document->original_name }}</p>
                                                        @endforeach

                                                    </div>

                                                @endif

                                            </div>

                                        @endif

                                    @elseif ($question->question_type === 'multiple_choice')

                                        @php
                                            $maxSelections = $question->metadata['max_selections'] ?? null;
                                        @endphp

                                        {{-- CHOIX MULTIPLES : CARTES DEUX PAR DEUX --}}

                                        <div
                                            class="grid grid-cols-1 gap-3 sm:grid-cols-2"
                                            @if ($maxSelections)
                                                data-max-selections="{{ $maxSelections }}"
                                            @endif
                                        >

                                            @foreach ($question->options as $option)

                                                <label class="flex h-full cursor-pointer items-start gap-3 rounded-xl border border-border bg-white p-3 transition duration-200 hover:border-primary hover:bg-background has-[:checked]:border-primary has-[:checked]:bg-primary-light has-[:checked]:shadow-sm sm:p-4">

                                                    <input
                                                        type="checkbox"
                                                        name="answers[{{ $question->id }}][]"
                                                        value="{{ $option->id }}"
                                                        class="multiple-choice-option mt-1 h-4 w-4 shrink-0 accent-primary"
                                                        @checked(
                                                            in_array($option->id, old(
                                                                'answers.'.$question->id,
                                                                $selectedOptionIds
                                                            ))
                                                        )
                                                    >

                                                    <span class="text-sm font-medium leading-6 text-slate-700">
                                                        {{ $option->label }}
                                                    </span>

                                                </label>

                                            @endforeach

                                        </div>

                                        @if ($maxSelections)

                                            <p class="mt-2 text-xs leading-5 text-muted">
                                                Vous pouvez sélectionner au maximum {{ $maxSelections }} choix.
                                            </p>

                                        @endif

                                    @endif

                                </div>

                            @endforeach

                        @else

                            <p class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">
                                La section {{ $definition['code'] }} est introuvable dans le questionnaire.
                            </p>

                        @endif

                    </section>

                @endforeach

                {{-- NAVIGATION ENTRE LES ÉTAPES --}}

                <div class="mt-7 flex flex-col-reverse gap-3 border-t border-border pt-5 sm:flex-row sm:items-center sm:justify-between">

                    <button
                        type="button"
                        id="previousStep"
                        class="rounded-xl border border-border bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:border-primary hover:bg-background hover:text-primary-dark"
                    >
                        ← Précédent
                    </button>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        <button
                            type="submit"
                            formaction="{{ route('diagnostic.professional.save-exit') }}"
                            formnovalidate
                            class="rounded-xl border border-primary px-5 py-3 text-sm font-bold text-primary-dark transition hover:bg-primary-light"
                        >
                            Enregistrer et quitter
                        </button>

                        <button
                            type="button"
                            id="nextStep"
                            class="rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/20"
                        >
                            Suivant →
                        </button>

                        <button
                            type="submit"
                            id="finalSubmit"
                            formaction="{{ route('diagnostic.professional.submit') }}"
                            class="hidden rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark"
                        >
                            Valider le diagnostic
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const steps = Array.from(document.querySelectorAll('.diagnostic-step'));
    const indicators = Array.from(document.querySelectorAll('.step-indicator'));

    const previousButton = document.getElementById('previousStep');
    const nextButton = document.getElementById('nextStep');
    const finalButton = document.getElementById('finalSubmit');

    const progressBar = document.getElementById('progressBar');
    const stepCounter = document.getElementById('stepCounter');

    const form = document.getElementById('professionalDiagnosticForm');

    let currentStep = 1;
    const totalSteps = steps.length;

    function displayStep(stepNumber) {
        currentStep = stepNumber;

        steps.forEach((step, index) => {
            step.classList.toggle('hidden', index + 1 !== stepNumber);
        });

        indicators.forEach((indicator, index) => {
            const active = index + 1 === stepNumber;

            indicator.classList.toggle('bg-blue-700', active);
            indicator.classList.toggle('text-white', active);
            indicator.classList.toggle('border-blue-700', active);

            indicator.classList.toggle('bg-white', !active);
            indicator.classList.toggle('text-gray-600', !active);
        });

        previousButton.classList.toggle('invisible', stepNumber === 1);
        nextButton.classList.toggle('hidden', stepNumber === totalSteps);
        finalButton.classList.toggle('hidden', stepNumber !== totalSteps);

        progressBar.style.width = `${(stepNumber / totalSteps) * 100}%`;
        stepCounter.textContent = `Étape ${stepNumber} sur ${totalSteps}`;

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    nextButton.addEventListener('click', function () {
        if (currentStep < totalSteps) {
            displayStep(currentStep + 1);
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStep > 1) {
            displayStep(currentStep - 1);
        }
    });

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', function () {
            displayStep(Number(indicator.dataset.step));
        });
    });

    // Filtrage des communes selon le département choisi.
    const departmentInputs = document.querySelectorAll('[data-department-choice]');
    const communeContainer = document.querySelector('[data-question-code="PRO_1_7_COMMUNE"]');

    function filterCommunes() {
        if (!communeContainer) return;

        const selectedDepartment = document.querySelector(
            '[data-department-choice]:checked'
        )?.dataset.departmentChoice;

        const communeOptions = communeContainer.querySelectorAll('[data-department]');

        communeOptions.forEach((label) => {
            const matches = selectedDepartment &&
                label.dataset.department === selectedDepartment;

            label.classList.toggle('hidden', !matches);

            const input = label.querySelector('input');

            if (!matches && input.checked) {
                input.checked = false;
            }
        });
    }

    departmentInputs.forEach((input) => {
        input.addEventListener('change', filterCommunes);
    });

    filterCommunes();

    // Affichage conditionnel du champ de téléversement du CV.
    const cvContainer = document.getElementById('cvUploadContainer');
    const cvInputs = document.querySelectorAll('[data-cv-choice]');

    function toggleCvUpload() {
        if (!cvContainer) return;

        const selected = document.querySelector('[data-cv-choice]:checked');
        cvContainer.classList.toggle('hidden', selected?.dataset.cvChoice !== 'oui');
    }

    cvInputs.forEach((input) => {
        input.addEventListener('change', toggleCvUpload);
    });

    toggleCvUpload();

    // Limitation du nombre de choix multiples.
    document.querySelectorAll('[data-max-selections]').forEach((container) => {
        const max = Number(container.dataset.maxSelections);
        const checkboxes = container.querySelectorAll('input[type="checkbox"]');

        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', function () {
                const checked = container.querySelectorAll(
                    'input[type="checkbox"]:checked'
                );

                if (checked.length > max) {
                    checkbox.checked = false;
                    alert(`Vous pouvez sélectionner au maximum ${max} choix.`);
                }
            });
        });
    });

    displayStep(1);

    // Avant toute soumission, afficher les éventuelles erreurs dans leur étape.
    form.addEventListener('submit', function (event) {
        const submitter = event.submitter;

        if (submitter && submitter.hasAttribute('formaction')) {
            const target = submitter.getAttribute('formaction');

            if (target.includes('/valider')) {
                const requiredFields = form.querySelectorAll(
                    '[required]:not([type="radio"]):not([type="checkbox"])'
                );

                let firstInvalid = null;

                requiredFields.forEach((field) => {
                    if (!field.value.trim() && !firstInvalid) {
                        firstInvalid = field;
                    }
                });

                if (firstInvalid) {
                    const containingStep = firstInvalid.closest('.diagnostic-step');

                    if (containingStep) {
                        displayStep(Number(containingStep.dataset.step));
                    }

                    event.preventDefault();
                    firstInvalid.focus();
                    return;
                }
            }
        }
    });
});
</script>

@endsection
