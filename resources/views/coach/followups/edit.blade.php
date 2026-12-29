
@extends('layouts.coach')

@section('title', 'Modifier le compte rendu')

@section('content')
<div class="mx-auto max-w-2xl space-y-5">

    {{-- En-tête --}}
    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-text">
                    Modifier le compte rendu de suivi
                </h2>
                <p class="mt-1 text-xs text-muted">
                    Actualisez les informations de l'entretien et son compte rendu.
                </p>
            </div>

            <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}"
               class="text-xs font-semibold text-primary-dark hover:underline">
                &larr; Retour au dossier
            </a>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

        <form action="{{ route('coach.followups.update', $followUp) }}"
              method="POST"
              class="space-y-4">

            @csrf
            @method('PUT')

            {{-- Date de l'entretien --}}
            <div>
                <label for="follow_up_date" class="mb-1 block text-xs font-semibold text-text">
                    Date de l'entretien <span class="text-red-500">*</span>
                </label>

                <input
                    type="date"
                    id="follow_up_date"
                    name="follow_up_date"
                    value="{{ old('follow_up_date', optional($followUp->follow_up_date)->format('Y-m-d')) }}"
                    required
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >

                @error('follow_up_date')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Sujet --}}
            <div>
                <label for="subject" class="mb-1 block text-xs font-semibold text-text">
                    Sujet de l'entretien <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    value="{{ old('subject', $followUp->subject) }}"
                    maxlength="255"
                    required
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >

                @error('subject')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type d'action --}}
            <div>
                <label for="action_type" class="mb-1 block text-xs font-semibold text-text">
                    Type d'action <span class="text-red-500">*</span>
                </label>

                <select
                    id="action_type"
                    name="action_type"
                    required
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >
                    <option value="">Sélectionner un type d'action</option>

                    @foreach([
                        'COACHING' => 'Coaching',
                        'FORMATION' => 'Formation',
                        'ACCOMPAGNEMENT' => 'Accompagnement',
                        'ORIENTATION' => 'Orientation',
                        'SUIVI' => 'Suivi',
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            {{ old('action_type', $followUp->action_type) === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>

                    @endforeach
                </select>

                @error('action_type')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Objectif --}}
            <div>
                <label for="objective" class="mb-1 block text-xs font-semibold text-text">
                    Objectif du suivi <span class="text-red-500">*</span>
                </label>

                <textarea
                    id="objective"
                    name="objective"
                    rows="4"
                    maxlength="5000"
                    required
                    placeholder="Décrivez l'objectif de cet entretien ou de cette séance..."
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >{{ old('objective', $followUp->objective) }}</textarea>

                @error('objective')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Observation --}}
            <div>
                <label for="observation" class="mb-1 block text-xs font-semibold text-text">
                    Observations / Compte rendu
                </label>

                <textarea
                    id="observation"
                    name="observation"
                    rows="4"
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    placeholder="Décrivez le déroulement de l'entretien..."
                >{{ old('observation', $followUp->observation) }}</textarea>

                @error('observation')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Progression --}}
            <div>
                <label for="progress" class="mb-1 block text-xs font-semibold text-text">
                    Progression constatée
                </label>

                <textarea
                    id="progress"
                    name="progress"
                    rows="3"
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    placeholder="Décrivez les progrès réalisés..."
                >{{ old('progress', $followUp->progress) }}</textarea>

                @error('progress')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Difficultés --}}
            <div>
                <label for="difficulties" class="mb-1 block text-xs font-semibold text-text">
                    Difficultés rencontrées
                </label>

                <textarea
                    id="difficulties"
                    name="difficulties"
                    rows="3"
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    placeholder="Indiquez les difficultés rencontrées..."
                >{{ old('difficulties', $followUp->difficulties) }}</textarea>

                @error('difficulties')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Prochaines actions --}}
            <div>
                <label for="next_actions" class="mb-1 block text-xs font-semibold text-text">
                    Prochaines actions
                </label>

                <textarea
                    id="next_actions"
                    name="next_actions"
                    rows="3"
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    placeholder="Précisez les actions à réaliser..."
                >{{ old('next_actions', $followUp->next_actions) }}</textarea>

                @error('next_actions')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Statut --}}
            <div>
                <label for="status" class="mb-1 block text-xs font-semibold text-text">
                    Statut du suivi <span class="text-red-500">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    required
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >
                    <option value="completed" {{ old('status', $followUp->status) === 'completed' ? 'selected' : '' }}>
                        Réalisé
                    </option>

                    <option value="planned" {{ old('status', $followUp->status) === 'planned' ? 'selected' : '' }}>
                        Planifié
                    </option>

                    <option value="cancelled" {{ old('status', $followUp->status) === 'cancelled' ? 'selected' : '' }}>
                        Annulé
                    </option>
                </select>

                @error('status')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Prochain suivi --}}
            <div>
                <label for="next_follow_up_date" class="mb-1 block text-xs font-semibold text-text">
                    Date du prochain suivi
                </label>

                <input
                    type="date"
                    id="next_follow_up_date"
                    name="next_follow_up_date"
                    min="{{ old('follow_up_date', optional($followUp->follow_up_date)->format('Y-m-d')) }}"
                    value="{{ old('next_follow_up_date', optional($followUp->next_follow_up_date)->format('Y-m-d')) }}"
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >

                @error('next_follow_up_date')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="flex flex-wrap justify-end gap-2 border-t border-border pt-4">

                <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}"
                   class="rounded-lg border border-border bg-background px-4 py-2.5 text-xs font-semibold text-text transition hover:border-primary">
                    Annuler
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark"
                >
                    Mettre à jour le compte rendu
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
