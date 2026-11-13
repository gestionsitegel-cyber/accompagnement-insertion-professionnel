@extends('layouts.coach')

@section('title', 'Modifier l’action de coaching')

@section('content')
<div class="mx-auto max-w-2xl space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-text">Modifier l'action de coaching</h2>
                <p class="mt-1 text-xs text-muted">Actualisez les informations de cette action.</p>
            </div>

            <a
                href="{{ route('coach.beneficiaries.show', $action->beneficiary_id) }}"
                class="text-xs font-semibold text-primary-dark hover:underline"
            >
                &larr; Retour au dossier
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <form action="{{ route('coach.actions.update', $action) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Type d'Action</label>
                <select name="action_type" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                    @foreach(['FORMATION', 'COACHING', 'ACCOMPAGNEMENT', 'ORIENTATION', 'SUIVI'] as $type)
                        <option value="{{ $type }}" {{ old('action_type', $action->action_type) === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Titre</label>
                <input type="text" name="title" value="{{ old('title', $action->title) }}" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ old('description', $action->description) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Date de l'action</label>
                <input type="date" name="action_date" value="{{ old('action_date', optional($action->action_date)->format('Y-m-d')) }}" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Statut</label>
                <select name="status" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="planned" {{ old('status', $action->status) === 'planned' ? 'selected' : '' }}>Planifiée</option>
                    <option value="completed" {{ old('status', $action->status) === 'completed' ? 'selected' : '' }}>Réalisée</option>
                    <option value="cancelled" {{ old('status', $action->status) === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Notes / Remarques</label>
                <textarea name="notes" rows="3" class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ old('notes', $action->notes) }}</textarea>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-border pt-4">
                <a href="{{ route('coach.beneficiaries.show', $action->beneficiary_id) }}" class="rounded-lg border border-border bg-background px-4 py-2.5 text-xs font-semibold text-text transition hover:border-primary">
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