@extends('layouts.coach')

@section('title', 'Modifier le compte rendu')

@section('content')
<div class="mx-auto max-w-2xl space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-text">Modifier le compte rendu de suivi</h2>
                <p class="mt-1 text-xs text-muted">Actualisez les informations de l'entretien.</p>
            </div>

            <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}" class="text-xs font-semibold text-primary-dark hover:underline">
                &larr; Retour au dossier
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <form action="{{ route('coach.followups.update', $followUp) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Date de l'entretien</label>
                <input type="date" name="follow_up_date" value="{{ old('follow_up_date', optional($followUp->follow_up_date)->format('Y-m-d')) }}" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Sujet</label>
                <input type="text" name="subject" value="{{ old('subject', $followUp->subject) }}" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Observation / Progrès</label>
                <textarea name="observation" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ old('observation', $followUp->observation) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Difficultés rencontrées</label>
                <textarea name="difficulties" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ old('difficulties', $followUp->difficulties) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Prochaines actions</label>
                <textarea name="next_actions" rows="2" class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ old('next_actions', $followUp->next_actions) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Statut</label>
                <select name="status" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="completed" {{ old('status', $followUp->status) === 'completed' ? 'selected' : '' }}>Réalisé</option>
                    <option value="planned" {{ old('status', $followUp->status) === 'planned' ? 'selected' : '' }}>Planifié</option>
                    <option value="cancelled" {{ old('status', $followUp->status) === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-border pt-4">
                <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}" class="rounded-lg border border-border bg-background px-4 py-2.5 text-xs font-semibold text-text transition hover:border-primary">
                    Annuler
                </a>

                <button type="submit" class="rounded-lg bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection