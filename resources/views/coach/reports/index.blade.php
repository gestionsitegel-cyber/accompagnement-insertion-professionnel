@extends('layouts.coach')

@section('title', 'Rapports d’accompagnement')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Rapports d'Accompagnement</h2>
            <p class="text-sm text-gray-600">Historique complet de l'ensemble des bilans et rapports rédigés pour vos bénéficiaires.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                <tr>
                    <th class="px-6 py-3">Bénéficiaire</th>
                    <th class="px-6 py-3">Type de Rapport</th>
                    <th class="px-6 py-3">Titre</th>
                    <th class="px-6 py-3">Généré le</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($reports as $report)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $report->beneficiary->first_name ?? '' }} {{ $report->beneficiary->last_name ?? 'Inconnu' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 font-semibold bg-emerald-50 text-emerald-700">
                                {{ $report->report_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-700 font-medium">{{ $report->title }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $report->generated_at?->format('d/m/Y à H:i') ?? 'Aucun' }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('coach.reports.show', $report) }}" class="text-emerald-700 hover:text-emerald-900 font-semibold">Consulter</a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('coach.reports.edit', $report) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Modifier</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">Aucun rapport généré pour l'instant.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $reports->links() }}
        </div>
    </div>
</div>
@endsection