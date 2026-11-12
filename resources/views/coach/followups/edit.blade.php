@extends('layouts.coach')

@section('title', 'Modifier le compte rendu')

@section('content')
<div class="max-w-2xl mx-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-900">Modifier le compte rendu de suivi</h2>
        <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900">
            &larr; Retour au dossier
        </a>
    </div>

    <form action="{{ route('coach.followups.update', $followUp) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Date de l'entretien</label>
            <input type="date" name="follow_up_date" value="{{ old('follow_up_date', optional($followUp->follow_up_date)->format('Y-m-d')) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Sujet</label>
            <input type="text" name="subject" value="{{ old('subject', $followUp->subject) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Observation / Progrès</label>
            <textarea name="observation" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">{{ old('observation', $followUp->observation) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Difficultés rencontrées</label>
            <textarea name="difficulties" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">{{ old('difficulties', $followUp->difficulties) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Prochaines actions</label>
            <textarea name="next_actions" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">{{ old('next_actions', $followUp->next_actions) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Statut</label>
            <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
                <option value="completed" {{ old('status', $followUp->status) === 'completed' ? 'selected' : '' }}>Réalisé</option>
                <option value="planned" {{ old('status', $followUp->status) === 'planned' ? 'selected' : '' }}>Planifié</option>
                <option value="cancelled" {{ old('status', $followUp->status) === 'cancelled' ? 'selected' : '' }}>Annulé</option>
            </select>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('coach.beneficiaries.show', $followUp->beneficiary_id) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection