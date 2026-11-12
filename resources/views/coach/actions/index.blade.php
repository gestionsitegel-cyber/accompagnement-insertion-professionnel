@extends('layouts.coach')

@section('title', 'Actions de coaching')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Mes Actions de Coaching</h2>
            <p class="text-sm text-gray-600">Suivez l'ensemble des interventions, formations et accompagnements planifiés ou réalisés.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                <tr>
                    <th class="px-6 py-3">Bénéficiaire</th>
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Titre / Sujet</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3">Statut</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($actions as $action)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $action->beneficiary->first_name ?? '' }} {{ $action->beneficiary->last_name ?? 'Inconnu' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 font-semibold bg-indigo-50 text-indigo-700">
                                {{ $action->action_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-700 font-medium">{{ $action->title }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ \Carbon\Carbon::parse($action->action_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'planned' => 'bg-amber-100 text-amber-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="inline-flex rounded-full px-2.5 py-1 font-semibold capitalize {{ $statusColors[$action->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $action->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('coach.beneficiaries.show', $action->beneficiary_id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Voir dossier</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Aucune action de coaching enregistrée pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $actions->links() }}
        </div>
    </div>
</div>
@endsection