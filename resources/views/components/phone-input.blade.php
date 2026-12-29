@props([
    'name',
    'label' => 'Téléphone / WhatsApp',
    'value' => null,
    'required' => false,
    'disabled' => false,
    'placeholder' => '22901XXXXXXXX',
    'help' => 'Format attendu : 22901XXXXXXXX (13 chiffres).',
    'id' => null,
    'labelClass' => '',
    'inputClass' => '',
])

@php
    $id = $id ?? $name;
    $phoneValue = old($name, $value);
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">

    <label
        for="{{ $id }}"
        @class([
            'block text-sm font-medium text-gray-700',
            $labelClass,
        ])
    >
        {{ $label }}

        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <input
        type="tel"
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ $phoneValue }}"
        inputmode="numeric"
        maxlength="13"
        minlength="13"
        pattern="22901[0-9]{8}"
        placeholder="{{ $placeholder }}"
        title="Saisissez un numéro au format 22901XXXXXXXX"
        autocomplete="tel"
        @required($required)
        @disabled($disabled)
        {{ $attributes->class([
            'w-full rounded-lg border px-3 py-2.5 text-sm shadow-sm',
            'border-red-500 focus:border-red-500 focus:ring-red-500' => $hasError,
            'border-gray-300 focus:border-sky-500 focus:ring-sky-500' => !$hasError,
            'bg-gray-100 cursor-not-allowed' => $disabled,
            $inputClass,
        ]) }}
    >

    @if($help)
        <p class="text-xs text-gray-500">
            {{ $help }}
        </p>
    @endif

    @error($name)
        <p class="text-xs text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>
