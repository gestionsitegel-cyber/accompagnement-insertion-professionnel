@extends('layouts.coach')

@section('title', 'Modifier le rapport')

@section('content')
<div class="mx-auto max-w-2xl space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-text">Modifier le rapport</h2>
                <p class="mt-1 text-xs text-muted">Actualisez le contenu et les informations du rapport.</p>
            </div>

            <a href="{{ route('coach.reports.show', $report) }}" class="text-xs font-semibold text-primary-dark hover:underline">
                &larr; Retour au rapport
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <form action="{{ route('coach.reports.update', $report) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Type de Rapport</label>
                <input type="text" name="report_type" value="{{ old('report_type', $report->report_type) }}" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Titre</label>
                <input type="text" name="title" value="{{ old('title', $report->title) }}" required class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">Contenu / Synthèse</label>
                <textarea name="content" rows="6" class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs leading-relaxed text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ old('content', $report->content) }}</textarea>
            </div>

            <input type="hidden" name="format" value="{{ $report->format }}">

            <div class="flex flex-wrap justify-end gap-2 border-t border-border pt-4">
                <a href="{{ route('coach.reports.show', $report) }}" class="rounded-lg border border-border bg-background px-4 py-2.5 text-xs font-semibold text-text transition hover:border-primary">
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