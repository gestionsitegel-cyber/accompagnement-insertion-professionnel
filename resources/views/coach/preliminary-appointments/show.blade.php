
@extends('layouts.coach')

@section('title', 'Consultation du rendez-vous préliminaire')

@section('content')

@php
    $beneficiary = $appointment->beneficiary;
    $session = $appointment->questionnaireSession;
    $version = $session?->questionnaireVersion;

    $statusLabels = [
        'pending' => 'En attente',
        'in_review' => 'En cours de traitement',
        'alternative_proposed' => 'Nouvelle date proposée',
        'confirmed' => 'Confirmé',
        'rejected' => 'Refusé',
        'cancelled' => 'Annulé',
        'completed' => 'Terminé',
        'no_show' => 'Absence du bénéficiaire',
        'contact_pending' => 'Contact à effectuer',
        'contacted' => 'Bénéficiaire contacté',
        'closed' => 'Clôturé',
        'paused' => 'En pause',
        'not_required' => 'Non requis',
    ];

    $outcomeLabels = [
        'orientation_to_start' => 'Orientation à démarrer',
        'additional_meeting_needed' => 'Une rencontre supplémentaire est nécessaire',
        'awaiting_beneficiary' => 'En attente du bénéficiaire',
        'follow_up_required' => 'Un suivi complémentaire est nécessaire',
    ];

    $status = $appointment->status;

    $canSubmitReport = in_array($status, [
        \App\Models\PreliminaryAppointmentRequest::STATUS_CONFIRMED,
        \App\Models\PreliminaryAppointmentRequest::STATUS_CONTACTED,
    ], true);

    $answersByQuestion = $session
        ? $session->answers->keyBy('question_id')
        : collect();

    $appointmentDate = $appointment->scheduled_start_at
        ?? $appointment->proposed_start_at
        ?? $appointment->alternative_start_at;
@endphp

<div class="space-y-5">

    {{-- Navigation et en-tête --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

        <div>
            <a href="{{ route('coach.preliminary-appointments.index') }}"
               class="inline-flex items-center gap-2 text-[11px] font-semibold text-muted transition hover:text-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Retour à mes rendez-vous
            </a>

            <h2 class="mt-3 text-lg font-bold text-text">
                Rencontre préliminaire
            </h2>

            <p class="mt-1 text-xs text-muted">
                Consultation du dossier et préparation du compte rendu.
            </p>
        </div>

        <span class="inline-flex w-fit items-center rounded-full border border-primary/20 bg-primary-light px-3 py-1.5 text-[11px] font-bold text-primary-dark">
            {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
        </span>

    </div>

    {{-- Informations bénéficiaire --}}
    <section class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="border-b border-border px-5 py-4">
            <h3 class="text-sm font-bold text-text">
                Informations du bénéficiaire
            </h3>
            <p class="mt-1 text-[11px] text-muted">
                Identification et coordonnées du bénéficiaire concerné.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Nom et prénom
                </p>
                <p class="mt-1.5 text-sm font-bold text-text">
                    {{ $beneficiary?->last_name }}
                    {{ $beneficiary?->first_name }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Référence dossier
                </p>
                <p class="mt-1.5 text-sm font-semibold text-primary-dark">
                    {{ $beneficiary?->reference ?? 'Non renseignée' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Téléphone
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $beneficiary?->phone ?? 'Non renseigné' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Adresse email
                </p>
                <p class="mt-1.5 break-all text-sm font-medium text-text">
                    {{ $beneficiary?->email ?? 'Non renseignée' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Ville / Commune
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $beneficiary?->city ?? 'Non renseignée' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Statut bénéficiaire
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $beneficiary?->status ?? 'Non renseigné' }}
                </p>
            </div>

        </div>
    </section>

    {{-- Informations rendez-vous --}}
    <section class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="border-b border-border px-5 py-4">
            <h3 class="text-sm font-bold text-text">
                Informations du rendez-vous
            </h3>
            <p class="mt-1 text-[11px] text-muted">
                Décision initiale, dates proposées et planification.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Décision du bénéficiaire
                </p>
                <p class="mt-1.5 text-sm font-semibold text-text">
                    @switch($appointment->decision)
                        @case('request_appointment')
                            Demande de rendez-vous
                            @break
                        @case('contact_later')
                            Demande de contact ultérieur
                            @break
                        @case('schedule_later')
                            Souhaite reporter
                            @break
                        @case('pause')
                            Souhaite mettre en pause
                            @break
                        @default
                            {{ $appointment->decision ?? 'Non renseignée' }}
                    @endswitch
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Date proposée initialement
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $appointment->proposed_start_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Date alternative
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $appointment->alternative_start_at?->format('d/m/Y à H:i') ?? 'Aucune proposition alternative' }}
                </p>
            </div>

            <div class="rounded-xl border border-primary/15 bg-primary-light/50 p-3">
                <p class="text-[10px] font-bold uppercase tracking-wide text-primary-dark">
                    Date planifiée
                </p>
                <p class="mt-1.5 text-sm font-bold text-text">
                    {{ $appointment->scheduled_start_at?->format('d/m/Y') ?? 'Non planifiée' }}
                </p>
                @if($appointment->scheduled_start_at)
                    <p class="mt-1 text-xs text-muted">
                        De {{ $appointment->scheduled_start_at->format('H:i') }}
                        @if($appointment->scheduled_end_at)
                            à {{ $appointment->scheduled_end_at->format('H:i') }}
                        @endif
                    </p>
                @endif
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Date de soumission
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $appointment->submitted_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                </p>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                    Affectation au coach
                </p>
                <p class="mt-1.5 text-sm font-medium text-text">
                    {{ $appointment->assignedCoach?->name ?? 'Coach non renseigné' }}
                </p>
            </div>

        </div>

        @if($appointment->beneficiary_note || $appointment->admin_note)
            <div class="grid grid-cols-1 gap-4 border-t border-border bg-background/50 p-5 md:grid-cols-2">

                @if($appointment->beneficiary_note)
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                            Observation du bénéficiaire
                        </p>
                        <p class="mt-2 whitespace-pre-line text-xs leading-5 text-text">
                            {{ $appointment->beneficiary_note }}
                        </p>
                    </div>
                @endif

                @if($appointment->admin_note)
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                            Note administrative
                        </p>
                        <p class="mt-2 whitespace-pre-line text-xs leading-5 text-text">
                            {{ $appointment->admin_note }}
                        </p>
                    </div>
                @endif

            </div>
        @endif

    </section>

    {{-- Questionnaire préliminaire --}}
    <section class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-border px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-sm font-bold text-text">
                    Questionnaire préliminaire
                </h3>
                <p class="mt-1 text-[11px] text-muted">
                    Réponses fournies par le bénéficiaire avant la rencontre.
                </p>
            </div>

            @if($version)
                <span class="w-fit rounded-full border border-border bg-background px-3 py-1 text-[10px] font-semibold text-muted">
                    Version {{ $version->version }}
                </span>
            @endif
        </div>

        @if(!$session)

            <div class="p-8 text-center">
                <p class="text-sm font-semibold text-text">
                    Aucune session de questionnaire associée.
                </p>
                <p class="mt-1 text-xs text-muted">
                    Les réponses préliminaires ne sont pas disponibles pour cette demande.
                </p>
            </div>

        @else

            <div class="flex flex-wrap gap-4 border-b border-border bg-background/50 px-5 py-3 text-[11px]">
                <div>
                    <span class="text-muted">Statut de la session :</span>
                    <span class="ml-1 font-semibold text-text">
                        {{ $session->status === 'completed' ? 'Terminée' : ucfirst($session->status) }}
                    </span>
                </div>

                <div>
                    <span class="text-muted">Début :</span>
                    <span class="ml-1 font-semibold text-text">
                        {{ $session->started_at?->format('d/m/Y à H:i') ?? 'Non renseigné' }}
                    </span>
                </div>

                <div>
                    <span class="text-muted">Fin :</span>
                    <span class="ml-1 font-semibold text-text">
                        {{ $session->completed_at?->format('d/m/Y à H:i') ?? 'Non renseignée' }}
                    </span>
                </div>
            </div>

            <div class="space-y-5 p-5">

                @forelse($version?->sections ?? [] as $section)

                    <div class="overflow-hidden rounded-xl border border-border">

                        <div class="border-b border-border bg-background px-4 py-3">
                            <h4 class="text-xs font-bold text-text">
                                {{ $section->sort_order }}.
                                {{ $section->title }}
                            </h4>

                            @if($section->description)
                                <p class="mt-1 text-[11px] leading-5 text-muted">
                                    {{ $section->description }}
                                </p>
                            @endif
                        </div>

                        <div class="divide-y divide-border">

                            @forelse($section->questions as $question)

                                @php
                                    $answer = $answersByQuestion->get($question->id);
                                    $valueJson = $answer?->value_json ?? [];

                                    $selectedIds = data_get($valueJson, 'option_ids', []);
                                    $selectedCodes = data_get($valueJson, 'option_codes', []);

                                    $selectedIds = is_array($selectedIds) ? $selectedIds : [];
                                    $selectedCodes = is_array($selectedCodes) ? $selectedCodes : [];

                                    $selectedOptions = $question->options->filter(function ($option) use ($selectedIds, $selectedCodes, $answer) {
                                        return in_array($option->id, $selectedIds)
                                            || in_array($option->code, $selectedCodes)
                                            || (int) $answer?->question_option_id === (int) $option->id;
                                    });

                                    $otherText = data_get($valueJson, 'other_text');
                                @endphp

                                <div class="grid grid-cols-1 gap-3 p-4 md:grid-cols-12">

                                    <div class="md:col-span-7">
                                        <div class="flex items-start gap-2">
                                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-primary-light text-[10px] font-bold text-primary-dark">
                                                {{ $loop->iteration }}
                                            </span>

                                            <div>
                                                <p class="text-xs font-semibold leading-5 text-text">
                                                    {{ $question->label }}

                                                    @if($question->is_required)
                                                        <span class="text-red-500">*</span>
                                                    @endif
                                                </p>

                                                @if($question->description)
                                                    <p class="mt-1 text-[10px] leading-4 text-muted">
                                                        {{ $question->description }}
                                                    </p>
                                                @endif

                                                <p class="mt-1 text-[10px] text-muted">
                                                    Type : {{ str_replace('_', ' ', $question->question_type) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="md:col-span-5">
                                        <p class="mb-1.5 text-[10px] font-bold uppercase tracking-wide text-muted">
                                            Réponse du bénéficiaire
                                        </p>

                                        @if(!$answer)

                                            <span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1.5 text-[10px] font-medium text-slate-500">
                                                Aucune réponse enregistrée
                                            </span>

                                        @else

                                            <div class="rounded-lg border border-primary/15 bg-primary-light/40 p-3">

                                                @if($selectedOptions->isNotEmpty())

                                                    <div class="space-y-1.5">
                                                        @foreach($selectedOptions as $option)
                                                            <p class="flex items-start gap-2 text-xs font-semibold text-primary-dark">
                                                                <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-primary"></span>
                                                                {{ $option->label }}
                                                            </p>
                                                        @endforeach
                                                    </div>

                                                @elseif($answer->questionOption)

                                                    <p class="text-xs font-semibold text-primary-dark">
                                                        {{ $answer->questionOption->label }}
                                                    </p>

                                                @elseif($answer->value !== null && $answer->value !== '')

                                                    <p class="whitespace-pre-line break-words text-xs font-medium text-text">
                                                        {{ $answer->value }}
                                                    </p>

                                                @elseif($answer->numeric_value !== null)

                                                    <p class="text-xs font-semibold text-text">
                                                        {{ $answer->numeric_value }}
                                                    </p>

                                                @elseif(data_get($valueJson, 'value') !== null)

                                                    <p class="whitespace-pre-line break-words text-xs text-text">
                                                        {{ data_get($valueJson, 'value') }}
                                                    </p>

                                                @else

                                                    <p class="text-xs text-muted">
                                                        Réponse enregistrée
                                                    </p>

                                                @endif

                                                @if($otherText)
                                                    <div class="mt-2 border-t border-primary/10 pt-2">
                                                        <p class="text-[10px] font-bold text-muted">
                                                            Précision complémentaire
                                                        </p>
                                                        <p class="mt-1 whitespace-pre-line text-xs text-text">
                                                            {{ $otherText }}
                                                        </p>
                                                    </div>
                                                @endif

                                            </div>

                                        @endif
                                    </div>

                                </div>

                            @empty

                                <p class="p-4 text-xs text-muted">
                                    Aucune question n'est enregistrée dans cette section.
                                </p>

                            @endforelse

                        </div>
                    </div>

                @empty

                    <div class="rounded-xl border border-dashed border-border p-8 text-center">
                        <p class="text-xs font-medium text-text">
                            Aucune section disponible pour cette version du questionnaire.
                        </p>
                    </div>

                @endforelse

            </div>

        @endif

    </section>

    {{-- Compte rendu de rencontre --}}
    <section class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="border-b border-border px-5 py-4">
            <h3 class="text-sm font-bold text-text">
                Compte rendu de la rencontre préliminaire
            </h3>
            <p class="mt-1 text-[11px] text-muted">
                Consignez les observations et la décision prise à l'issue de l'échange.
            </p>
        </div>

        @if($appointment->meeting_outcome)

            <div class="space-y-4 p-5">

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                        Résultat de la rencontre
                    </p>

                    <span class="mt-2 inline-flex rounded-full border border-primary/20 bg-primary-light px-3 py-1.5 text-xs font-bold text-primary-dark">
                        {{ $outcomeLabels[$appointment->meeting_outcome] ?? $appointment->meeting_outcome }}
                    </span>
                </div>

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-muted">
                        Compte rendu
                    </p>

                    <div class="mt-2 rounded-xl border border-border bg-background p-4">
                        <p class="whitespace-pre-line text-xs leading-6 text-text">
                            {{ $appointment->meeting_notes }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 text-[10px] text-muted">
                    <span>
                        Enregistré le :
                        <strong class="text-text">
                            {{ $appointment->completed_at?->format('d/m/Y à H:i') ?? 'Non renseigné' }}
                        </strong>
                    </span>

                    <span>
                        Par :
                        <strong class="text-text">
                            {{ $appointment->assignedCoach?->name ?? 'Coach affecté' }}
                        </strong>
                    </span>
                </div>

            </div>

        @elseif($canSubmitReport)

            <form action="{{ route('coach.preliminary-appointments.report.store', $appointment) }}"
                  method="POST"
                  class="space-y-5 p-5">

                @csrf

                <div>
                    <label for="meeting_outcome"
                           class="mb-2 block text-xs font-bold text-text">
                        Résultat de la rencontre
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="meeting_outcome"
                        name="meeting_outcome"
                        required
                        class="w-full rounded-lg border border-border bg-background px-3 py-3 text-xs text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                    >
                        <option value="">Sélectionner le résultat de la rencontre</option>

                        <option value="orientation_to_start" @selected(old('meeting_outcome') === 'orientation_to_start')>
                            Orientation à démarrer
                        </option>

                        <option value="additional_meeting_needed" @selected(old('meeting_outcome') === 'additional_meeting_needed')>
                            Une rencontre supplémentaire est nécessaire
                        </option>

                        <option value="awaiting_beneficiary" @selected(old('meeting_outcome') === 'awaiting_beneficiary')>
                            En attente du bénéficiaire
                        </option>

                        <option value="follow_up_required" @selected(old('meeting_outcome') === 'follow_up_required')>
                            Un suivi complémentaire est nécessaire
                        </option>
                    </select>

                    @error('meeting_outcome')
                        <p class="mt-1.5 text-[11px] font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="meeting_notes"
                           class="mb-2 block text-xs font-bold text-text">
                        Observations et compte rendu
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="meeting_notes"
                        name="meeting_notes"
                        rows="7"
                        required
                        minlength="10"
                        maxlength="10000"
                        placeholder="Décrivez les échanges avec le bénéficiaire, sa situation, ses besoins, les difficultés identifiées et les recommandations formulées..."
                        class="w-full rounded-lg border border-border bg-background px-3 py-3 text-xs leading-6 text-text outline-none transition placeholder:text-muted/70 focus:border-primary focus:ring-2 focus:ring-primary/10"
                    >{{ old('meeting_notes') }}</textarea>

                    @error('meeting_notes')
                        <p class="mt-1.5 text-[11px] font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="rounded-xl border border-primary/15 bg-primary-light/40 p-4">
                    <p class="text-[11px] font-semibold text-primary-dark">
                        Important
                    </p>
                    <p class="mt-1 text-[11px] leading-5 text-text">
                        L'enregistrement de ce compte rendu clôture la rencontre préliminaire. Si vous sélectionnez « Orientation à démarrer », vous pourrez ensuite déclencher explicitement le parcours d'orientation.
                    </p>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-3 text-xs font-bold text-white transition hover:bg-primary-dark">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer le compte rendu
                    </button>
                </div>

            </form>

        @else

            <div class="p-5">
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-xs font-semibold text-amber-800">
                        Le compte rendu n'est pas encore disponible.
                    </p>
                    <p class="mt-1 text-[11px] leading-5 text-amber-700">
                        Le rendez-vous doit être confirmé ou le contact doit avoir été effectué avant de pouvoir enregistrer le compte rendu.
                    </p>
                </div>
            </div>

        @endif

    </section>

    {{-- Démarrage de l'orientation --}}
    <section class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="border-b border-border px-5 py-4">
            <h3 class="text-sm font-bold text-text">
                Démarrage du parcours d'orientation
            </h3>

            <p class="mt-1 text-[11px] text-muted">
                Cette action ouvre le parcours du bénéficiaire après la rencontre préliminaire.
            </p>
        </div>

        <div class="p-5">

            @if($appointment->orientation_started_at)

                <div class="rounded-xl border border-primary/20 bg-primary-light/50 p-4">

                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-primary">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-primary-dark">
                                Orientation déjà déclenchée
                            </p>

                            <p class="mt-1 text-[11px] leading-5 text-text">
                                Le parcours d'orientation a été démarré le
                                {{ $appointment->orientation_started_at->format('d/m/Y à H:i') }}.
                            </p>

                            <p class="mt-1 text-[11px] text-muted">
                                Responsable :
                                {{ $appointment->orientationStarter?->name ?? 'Coach affecté' }}
                            </p>
                        </div>
                    </div>

                </div>

            @elseif($appointment->canStartOrientation())

                <div class="rounded-xl border border-primary/20 bg-primary-light/40 p-4">

                    <p class="text-xs font-bold text-primary-dark">
                        Conditions réunies
                    </p>

                    <p class="mt-1 text-[11px] leading-5 text-text">
                        La rencontre est terminée et le compte rendu recommande le démarrage de l'orientation. Vous pouvez maintenant ouvrir le parcours du bénéficiaire.
                    </p>

                    <form action="{{ route('coach.preliminary-appointments.report.store', $appointment) }}"
                          method="POST"
                          class="mt-4"
                          onsubmit="return confirm('Confirmez-vous le démarrage du parcours d’orientation pour ce bénéficiaire ?');">

                        @csrf

                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-3 text-xs font-bold text-white transition hover:bg-primary-dark">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13 5l7 7-7 7M5 12h14"/>
                            </svg>

                            Démarrer le parcours d'orientation
                        </button>

                    </form>

                </div>

            @else

                <div class="rounded-xl border border-border bg-background p-4">
                    <p class="text-xs font-semibold text-text">
                        Démarrage non disponible
                    </p>

                    <p class="mt-1 text-[11px] leading-5 text-muted">
                        Le parcours ne peut être déclenché que lorsque le rendez-vous est terminé et que le compte rendu indique « Orientation à démarrer ».
                    </p>

                    @if($appointment->status !== 'completed')
                        <p class="mt-2 text-[11px] font-medium text-muted">
                            Statut actuel :
                            {{ $statusLabels[$status] ?? $status }}
                        </p>
                    @elseif(!$appointment->meeting_outcome)
                        <p class="mt-2 text-[11px] font-medium text-muted">
                            Aucun résultat de rencontre n'a été enregistré.
                        </p>
                    @endif
                </div>

            @endif

        </div>

    </section>

</div>

@endsection
