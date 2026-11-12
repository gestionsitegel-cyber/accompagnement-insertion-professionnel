@extends('layouts.coach')

@section('title', 'Détail du Compte Rendu')

@section('content')
<div class="max-w-3xl mx-auto rounded-2xl border border-gray-200 bg-white p-8 shadow-sm space-y-6">
    <div class="flex justify-between items-center border-b pb-4">
        <div>
            @php
                $statusColors = [
                    'planned' => 'bg-amber-100 text-amber-800',
                    'completed' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];
            @endphp
            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold uppercase {{ $statusColors[$followUp->status] ?? 'bg-gray-100 text-gray-800' }} mb-2">
                {{ $followUp->status }}
            </span>
            <h2 class="text-xl font-bold text-gray-900">{{ $followUp->subject }}</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('coach.followups.edit', $followUp) }}" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                Modifier
            </a>
            <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900">
                &larr; Retour au dossier
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs bg-gray-50 p-4 rounded-xl border border-gray-200">
        <div>
            <span class="text-gray-400 block">Bénéficiaire</span>
            <strong class="text-gray-900">{{ $followUp->beneficiary->last_name ?? '' }} {{ $followUp->beneficiary->first_name ?? '' }}</strong>
        </div>
        <div>
            <span class="text-gray-400 block">Date de l'entretien</span>
            <strong class="text-gray-900">{{ $followUp->follow_up_date?->format('d/m/Y') }}</strong>
        </div>
        <div>
            <span class="text-gray-400 block">Prochain rendez-vous</span>
            <strong class="text-gray-900">{{ $followUp->next_follow_up_date?->format('d/m/Y') ?? 'Non planifié' }}</strong>
        </div>
    </div>

    <div class="space-y-4 text-xs">
        <div class="space-y-1">
            <h4 class="font-bold text-gray-700 uppercase tracking-wider">Observation / Progrès</h4>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-gray-800 whitespace-pre-line leading-relaxed">
                {{ $followUp->observation ?? 'Aucune observation enregistrée.' }}
            </div>
        </div>

        <div class="space-y-1">
            <h4 class="font-bold text-gray-700 uppercase tracking-wider">Difficultés rencontrées</h4>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-gray-800 whitespace-pre-line leading-relaxed">
                {{ $followUp->difficulties ?? 'Aucune difficulté signalée.' }}
            </div>
        </div>

        <div class="space-y-1">
            <h4 class="font-bold text-gray-700 uppercase tracking-wider">Prochaines actions</h4>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-gray-800 whitespace-pre-line leading-relaxed">
                {{ $followUp->next_actions ?? 'Aucune action définie.' }}
            </div>
        </div>
    </div>

    <div class="flex justify-end pt-4 border-t">
        <button onclick="window.print()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg shadow-sm transition">
            Imprimer / Exporter
        </button>
    </div>
</div>
@endsection