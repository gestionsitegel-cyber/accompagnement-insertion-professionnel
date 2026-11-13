@extends('layouts.coach')

@section('title', 'Actions de coaching')

@section('content')
<div class="space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <h2 class="text-lg font-bold text-text">Mes Actions de Coaching</h2>
        <p class="mt-1 text-xs text-muted">
            Suivez l'ensemble des interventions, formations et accompagnements planifiés ou réalisés.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">
                <thead class="bg-background text-[10px] font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Type</th>
                        <th class="whitespace-nowrap px-5 py-3">Titre / Sujet</th>
                        <th class="whitespace-nowrap px-5 py-3">Date</th>
                        <th class="whitespace-nowrap px-5 py-3">Statut</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border bg-white">
                    @forelse($actions as $action)
                        <tr class="transition hover:bg-primary-light/40">
                            <td class="whitespace-nowrap px-5 py-4 font-bold text-text">
                                {{ $action->beneficiary->first_name ?? '' }} {{ $action->beneficiary->last_name ?? 'Inconnu' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-primary-light px-2.5 py-1 text-[10px] font-semibold text-primary-dark">
                                    {{ $action->action_type }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-medium text-text">
                                {{ $action->title }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-muted">
                                {{ \Carbon\Carbon::parse($action->action_date)->format('d/m/Y') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @php
                                    $statusColors = [
                                        'planned' => 'bg-amber-50 text-amber-700',
                                        'completed' => 'bg-green-50 text-green-700',
                                        'cancelled' => 'bg-red-50 text-red-700',
                                    ];
                                @endphp

                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold capitalize {{ $statusColors[$action->status] ?? 'bg-background text-muted' }}">
                                    {{ $action->status }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a
                                    href="{{ route('coach.beneficiaries.show', $action->beneficiary_id) }}"
                                    class="font-semibold text-primary-dark transition hover:underline"
                                >
                                    Voir dossier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-xs italic text-muted">
                                Aucune action de coaching enregistrée pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-4">
            {{ $actions->links() }}
        </div>
    </div>
</div>
@endsection