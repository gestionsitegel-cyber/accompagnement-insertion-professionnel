@extends('layouts.coach')

@section('title', 'Consultation du Rapport')

@section('content')
<div class="max-w-3xl mx-auto rounded-2xl border border-gray-200 bg-white p-8 shadow-sm space-y-6">
    <div class="flex justify-between items-center border-b pb-4">
        <div>
            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-1">
                {{ $report->report_type }}
            </span>
            <h2 class="text-xl font-bold text-gray-900">{{ $report->title }}</h2>
        </div>
        <a href="{{ route('coach.beneficiaries.show', $report->beneficiary_id) }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900">
            &larr; Retour au dossier
        </a>
    </div>

    <div class="grid grid-cols-2 gap-4 text-xs bg-gray-50 p-4 rounded-xl border border-gray-200">
        <div><span class="text-gray-400 block">Bénéficiaire</span><strong>{{ $report->beneficiary->last_name }} {{ $report->beneficiary->first_name }}</strong></div>
        <div><span class="text-gray-400 block">Généré le</span><strong>{{ $report->generated_at?->format('d/m/Y à H:i') }}</strong></div>
        <div><span class="text-gray-400 block">Auteur</span><strong>{{ $report->generatedBy->name ?? 'Aucun' }}</strong></div>
        <div><span class="text-gray-400 block">Format</span><strong class="uppercase">{{ $report->format }}</strong></div>
    </div>

    <div class="space-y-2">
        <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Contenu du rapport</h4>
        <div class="p-6 bg-white rounded-xl border border-gray-200 text-sm text-gray-800 leading-relaxed min-h-[200px] whitespace-pre-line">
            {{ $report->content ?? 'Aucun contenu textuel enregistré.' }}
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t">
        <button onclick="window.print()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg shadow-sm transition">
            Imprimer / Exporter PDF
        </button>
    </div>
</div>
@endsection