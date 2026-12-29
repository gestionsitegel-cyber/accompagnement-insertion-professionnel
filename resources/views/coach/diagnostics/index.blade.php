
@extends('layouts.coach')

@section('title', 'Évaluations diagnostiques')

@section('content')
<div class="space-y-5">

    {{-- En-tête et recherche --}}
    <div class="flex flex-col items-start justify-between gap-4 rounded-2xl border border-border bg-white p-5 shadow-sm md:flex-row md:items-center">
        <div>
            <h2 class="text-lg font-bold text-text">Évaluations diagnostiques</h2>
            <p class="mt-1 text-xs text-muted">
                Sélectionnez un bénéficiaire pour administrer ou consulter ses diagnostics.
            </p>
        </div>

        <form action="{{ route('coach.diagnostics.index') }}" method="GET" class="flex w-full gap-2 md:w-auto">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Rechercher par nom, téléphone..."
                class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary md:w-64"
            >

            <button
                type="submit"
                class="shrink-0 rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark"
            >
                Filtrer
            </button>
        </form>
    </div>

    {{-- Tableau des bénéficiaires --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">

                <thead class="bg-background text-[10px] font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Téléphone / Email</th>
                        <th class="whitespace-nowrap px-5 py-3">Entreprise / Projet</th>
                        <th class="whitespace-nowrap px-5 py-3">Statut</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border bg-white">
                    @forelse($beneficiaries as $beneficiary)
                        <tr class="transition hover:bg-primary-light/40">

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-text">
                                {{ $beneficiary->last_name }} {{ $beneficiary->first_name }}
                            </td>

                            <td class="px-5 py-4 text-text">
                                <div>{{ $beneficiary->phone }}</div>
                                <span class="mt-1 block text-[11px] text-muted">
                                    {{ $beneficiary->email ?: 'Aucun email' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-text">
                                {{ $beneficiary->entreprise->name ?? 'Aucune entreprise enregistrée' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full bg-primary-light px-2.5 py-1 text-[10px] font-semibold text-primary-dark">
                                    {{ ucfirst($beneficiary->status ?? 'Non défini') }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a
                                    href="{{ route('coach.beneficiaries.show', $beneficiary) }}"
                                    class="inline-flex items-center rounded-lg border border-primary/20 bg-primary-light px-3 py-2 text-[11px] font-semibold text-primary-dark transition hover:border-primary hover:bg-primary hover:text-white"
                                >
                                    Choisir un diagnostic
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="text-xs font-medium text-text">
                                    Aucun bénéficiaire ne vous est actuellement assigné.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-4">
            {{ $beneficiaries->links() }}
        </div>
    </div>

</div>
@endsection
