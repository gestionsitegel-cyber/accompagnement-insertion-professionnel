@extends('layouts.coach')

@section('title', 'Consultation du Rapport')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

        {{-- En-tête du rapport --}}
        <div class="flex flex-col justify-between gap-4 border-b border-border pb-4 sm:flex-row sm:items-center">
            <div>
                <span class="mb-2 inline-flex rounded-full bg-primary-light px-2.5 py-1 text-[10px] font-semibold text-primary-dark">
                    {{ $report->report_type }}
                </span>

                <h2 class="text-lg font-bold text-text">{{ $report->title }}</h2>
            </div>

            <a
                href="{{ route('coach.beneficiaries.show', $report->beneficiary_id) }}"
                class="shrink-0 text-xs font-semibold text-primary-dark hover:underline"
            >
                &larr; Retour au dossier
            </a>
        </div>

        {{-- Informations du rapport --}}
        <div class="mt-5 grid grid-cols-1 gap-4 rounded-xl border border-border bg-background p-4 text-xs sm:grid-cols-2">
            <div>
                <span class="mb-1 block text-[11px] text-muted">Bénéficiaire</span>
                <strong class="font-semibold text-text">
                    {{ $report->beneficiary->last_name }} {{ $report->beneficiary->first_name }}
                </strong>
            </div>

            <div>
                <span class="mb-1 block text-[11px] text-muted">Généré le</span>
                <strong class="font-semibold text-text">
                    {{ $report->generated_at?->format('d/m/Y à H:i') }}
                </strong>
            </div>

            <div>
                <span class="mb-1 block text-[11px] text-muted">Auteur</span>
                <strong class="font-semibold text-text">
                    {{ $report->generatedBy->name ?? 'Aucun' }}
                </strong>
            </div>

            <div>
                <span class="mb-1 block text-[11px] text-muted">Format</span>
                <strong class="font-semibold uppercase text-text">
                    {{ $report->format }}
                </strong>
            </div>
        </div>

        {{-- Contenu --}}
        <div class="mt-5 space-y-2">
            <h4 class="text-xs font-bold uppercase tracking-wider text-text">
                Contenu du rapport
            </h4>

            <div class="min-h-[200px] whitespace-pre-line rounded-xl border border-border bg-background p-5 text-sm leading-relaxed text-text">
                {{ $report->content ?? 'Aucun contenu textuel enregistré.' }}
            </div>
        </div>

        {{-- Impression --}}
        <div class="mt-5 flex justify-end border-t border-border pt-4">
            <button
                onclick="window.print()"
                class="rounded-lg border border-border bg-background px-4 py-2 text-xs font-semibold text-text shadow-sm transition hover:border-primary hover:bg-primary-light"
            >
                Imprimer / Exporter PDF
            </button>
        </div>
    </div>
</div>
@endsection