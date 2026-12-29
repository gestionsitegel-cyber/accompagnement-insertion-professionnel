@extends('layouts.coach')

@section('title', 'Détail du Compte Rendu')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">

    @php
        $statusColors = [
            'planned' => 'bg-amber-50 text-amber-700',
            'completed' => 'bg-green-50 text-green-700',
            'cancelled' => 'bg-red-50 text-red-700',
        ];
    @endphp

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-4 sm:flex-row sm:items-center">
            <div>
                <span class="mb-2 inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase {{ $statusColors[$followUp->status] ?? 'bg-background text-muted' }}">
                    {{ $followUp->status }}
                </span>

                <h2 class="text-lg font-bold text-text">{{ $followUp->subject }}</h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('coach.followups.edit', $followUp) }}" class="rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark">
                    Modifier
                </a>

                <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}" class="text-xs font-semibold text-muted hover:text-primary-dark">
                    &larr; Retour au dossier
                </a>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 rounded-xl border border-border bg-background p-4 text-xs sm:grid-cols-3">
            <div>
                <span class="mb-1 block text-[11px] text-muted">Bénéficiaire</span>
                <strong class="font-semibold text-text">{{ $followUp->beneficiary->last_name ?? '' }} {{ $followUp->beneficiary->first_name ?? '' }}</strong>
            </div>

            <div>
                <span class="mb-1 block text-[11px] text-muted">Date de l'entretien</span>
                <strong class="font-semibold text-text">{{ $followUp->follow_up_date?->format('d/m/Y') }}</strong>
            </div>

            <div>
                <span class="mb-1 block text-[11px] text-muted">Prochain rendez-vous</span>
                <strong class="font-semibold text-text">{{ $followUp->next_follow_up_date?->format('d/m/Y') ?? 'Non planifié' }}</strong>
            </div>
        </div>

        <div class="mt-5 space-y-4 text-xs">
            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-text">Observation / Progrès</h4>
                <div class="min-h-16 rounded-xl border border-border bg-background p-4 leading-relaxed text-text whitespace-pre-line">
                    {{ $followUp->observation ?? 'Aucune observation enregistrée.' }}
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-text">Difficultés rencontrées</h4>
                <div class="min-h-16 rounded-xl border border-border bg-background p-4 leading-relaxed text-text whitespace-pre-line">
                    {{ $followUp->difficulties ?? 'Aucune difficulté signalée.' }}
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-text">Prochaines actions</h4>
                <div class="min-h-16 rounded-xl border border-border bg-background p-4 leading-relaxed text-text whitespace-pre-line">
                    {{ $followUp->next_actions ?? 'Aucune action définie.' }}
                </div>
            </div>
        </div>

        <div class="mt-5 space-y-4 text-xs">
            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-text">
                    Type d'action réalisé
                </h4>

                <div class="rounded-xl border border-border bg-background p-4 text-text">
                    {{ $followUp->action_type ?? 'Non renseigné' }}
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-wider text-text">
                    Objectif
                </h4>

                <div class="rounded-xl border border-border bg-background p-4 leading-relaxed text-text whitespace-pre-line">
                    {{ $followUp->objective ?? 'Non renseigné' }}
                </div>
            </div>
        </div>

        <div class="flex justify-end border-t border-border pt-4">
            <button onclick="window.print()" class="rounded-lg border border-border bg-background px-4 py-2 text-xs font-semibold text-text transition hover:border-primary hover:bg-primary-light">
                Imprimer / Exporter
            </button>
        </div>
    </div>
</div>
@endsection