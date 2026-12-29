
@props([
    'question',
    'option',
    'inputType' => 'radio',
    'inputName',
    'selected' => false,
    'otherText' => '',
    'choiceClass' => '',
    'fieldClass' => '',
])

<div class="space-y-2">

    {{-- Option Autre --}}
    <label class="{{ $choiceClass }}">

        <input
            type="{{ $inputType }}"
            name="{{ $inputName }}"
            value="{{ $option->id }}"
            data-question-id="{{ $question->id }}"
            data-option-code="autre"
            class="mt-0.5 h-4 w-4 shrink-0 border-border text-primary focus:ring-primary {{ $inputType === 'checkbox' ? 'rounded' : '' }}"
            @checked($selected)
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

    {{-- Champ de précision --}}
    <div
        id="other-field-{{ $question->id }}"
        class="{{ $selected ? '' : 'hidden' }} mt-3 rounded-xl border border-primary/15 bg-primary-light/30 p-3"
    >

        <label
            for="answers_other_{{ $question->id }}"
            class="mb-1.5 block text-sm font-semibold text-primary-dark"
        >
            Précisez votre réponse :
        </label>

        <input
            type="text"
            id="answers_other_{{ $question->id }}"
            name="answers_other[{{ $question->id }}]"
            value="{{ $otherText }}"
            maxlength="1000"
            class="{{ $fieldClass }}"
            placeholder="Précisez ici..."
        >

        @error('answers_other.' . $question->id)
            <p class="mt-1 text-xs text-red-600">
                {{ $message }}
            </p>
        @enderror

    </div>

</div>
