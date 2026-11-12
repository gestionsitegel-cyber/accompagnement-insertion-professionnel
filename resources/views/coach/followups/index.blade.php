@extends('layouts.coach')

@section('title', 'Comptes rendus et Suivis')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Comptes Rendus de Suivi</h2>
            <p class="text-sm text-gray-600">Historique complet de vos entretiens, observations et progression des bénéficiaires.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                <tr>
                    <th class="px-6 py-3">Bénéficiaire</th>
                    <th class="px-6 py-3">Sujet de l'entretien</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3">Difficultés notées</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($followUps as $followUp)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $followUp->beneficiary->first_name ?? '' }} {{ $followUp->beneficiary->last_name ?? 'Inconnu' }}
                        </td>
                        <td class="px-6 py-4 text-gray-700 font-medium">{{ $followUp->subject }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-gray-600 truncate max-w-xs">{{ $followUp->difficulties ?? 'Aucune' }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('coach.followups.show', $followUp) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Consulter</a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('coach.followups.edit', $followUp) }}" class="text-emerald-600 hover:text-emerald-900 font-semibold">Modifier</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">Aucun compte rendu enregistré pour l'instant.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $followUps->links() }}
        </div>
    </div>
</div>
@endsection