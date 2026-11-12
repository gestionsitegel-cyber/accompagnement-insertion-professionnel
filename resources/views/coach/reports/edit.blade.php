@extends('layouts.coach')

@section('title', 'Modifier le rapport')

@section('content')
<div class="max-w-2xl mx-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-900">Modifier le rapport</h2>
        <a href="{{ route('coach.reports.show', $report) }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900">
            &larr; Retour au rapport
        </a>
    </div>

    <form action="{{ route('coach.reports.update', $report) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Type de Rapport</label>
            <input type="text" name="report_type" value="{{ old('report_type', $report->report_type) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Titre</label>
            <input type="text" name="title" value="{{ old('title', $report->title) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Contenu / Synthèse</label>
            <textarea name="content" rows="6" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">{{ old('content', $report->content) }}</textarea>
        </div>

        <input type="hidden" name="format" value="{{ $report->format }}">

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('coach.reports.show', $report) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection