@extends('layouts.coach')

@section('title', 'Modifier l’action de coaching')

@section('content')
<div class="max-w-2xl mx-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-900">Modifier l'action de coaching</h2>
        <a href="{{ route('coach.beneficiaries.show', $action->beneficiary_id) }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900">
            &larr; Retour au dossier
        </a>
    </div>

    <form action="{{ route('coach.actions.update', $action) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Type d'Action</label>
            <select name="action_type" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
                @foreach(['FORMATION', 'COACHING', 'ACCOMPAGNEMENT', 'ORIENTATION', 'SUIVI'] as $type)
                    <option value="{{ $type }}" {{ old('action_type', $action->action_type) === $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Titre</label>
            <input type="text" name="title" value="{{ old('title', $action->title) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">{{ old('description', $action->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Date de l'action</label>
            <input type="date" name="action_date" value="{{ old('action_date', optional($action->action_date)->format('Y-m-d')) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Statut</label>
            <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
                <option value="planned" {{ old('status', $action->status) === 'planned' ? 'selected' : '' }}>Planifiée</option>
                <option value="completed" {{ old('status', $action->status) === 'completed' ? 'selected' : '' }}>Réalisée</option>
                <option value="cancelled" {{ old('status', $action->status) === 'cancelled' ? 'selected' : '' }}>Annulée</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Notes / Remarques</label>
            <textarea name="notes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs">{{ old('notes', $action->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('coach.beneficiaries.show', $action->beneficiary_id) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection