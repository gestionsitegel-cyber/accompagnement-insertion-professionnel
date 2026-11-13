@extends('layouts.coach')

@section('title', 'Rapports d’accompagnement')

@section('content')
<div class="space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <h2 class="text-lg font-bold text-text">Rapports d'Accompagnement</h2>
        <p class="mt-1 text-xs text-muted">
            Historique complet de l'ensemble des bilans et rapports rédigés pour vos bénéficiaires.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">
                <thead class="bg-background text-[10px] font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Type de Rapport</th>
                        <th class="whitespace-nowrap px-5 py-3">Titre</th>
                        <th class="whitespace-nowrap px-5 py-3">Généré le</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border bg-white">
                    @forelse($reports as $report)
                        <tr class="transition hover:bg-primary-light/40">
                            <td class="whitespace-nowrap px-5 py-4 font-bold text-text">
                                {{ $report->beneficiary->first_name ?? '' }} {{ $report->beneficiary->last_name ?? 'Inconnu' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-primary-light px-2.5 py-1 text-[10px] font-semibold text-primary-dark">
                                    {{ $report->report_type }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-medium text-text">
                                {{ $report->title }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-muted">
                                {{ $report->generated_at?->format('d/m/Y à H:i') ?? 'Aucun' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('coach.reports.show', $report) }}" class="font-semibold text-primary-dark hover:underline">
                                        Consulter
                                    </a>

                                    <a href="{{ route('coach.reports.edit', $report) }}" class="font-semibold text-primary-dark hover:underline">
                                        Modifier
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-xs italic text-muted">
                                Aucun rapport généré pour l'instant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-4">
            {{ $reports->links() }}
        </div>
    </div>
</div>
@endsection