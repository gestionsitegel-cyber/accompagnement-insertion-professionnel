@extends('layouts.coach')

@section('title', 'Comptes rendus et Suivis')

@section('content')
<div class="space-y-5">

    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">
        <h2 class="text-lg font-bold text-text">Comptes Rendus de Suivi</h2>
        <p class="mt-1 text-xs text-muted">
            Historique complet de vos entretiens, observations et progression des bénéficiaires.
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">
                <thead class="bg-background text-[10px] font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Sujet de l'entretien</th>
                        <th class="whitespace-nowrap px-5 py-3">Date</th>
                        <th class="whitespace-nowrap px-5 py-3">Difficultés notées</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border bg-white">
                    @forelse($followUps as $followUp)
                        <tr class="transition hover:bg-primary-light/40">
                            <td class="whitespace-nowrap px-5 py-4 font-bold text-text">
                                {{ $followUp->beneficiary->first_name ?? '' }} {{ $followUp->beneficiary->last_name ?? 'Inconnu' }}
                            </td>

                            <td class="px-5 py-4 font-medium text-text">
                                {{ $followUp->subject }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-muted">
                                {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('d/m/Y') }}
                            </td>

                            <td class="max-w-xs truncate px-5 py-4 text-muted">
                                {{ $followUp->difficulties ?? 'Aucune' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('coach.followups.show', $followUp) }}" class="font-semibold text-primary-dark hover:underline">
                                        Consulter
                                    </a>
                                    <a href="{{ route('coach.followups.edit', $followUp) }}" class="font-semibold text-primary-dark hover:underline">
                                        Modifier
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-xs italic text-muted">
                                Aucun compte rendu enregistré pour l'instant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-4">
            {{ $followUps->links() }}
        </div>
    </div>
</div>
@endsection