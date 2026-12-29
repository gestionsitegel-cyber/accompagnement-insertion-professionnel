
@extends('layouts.coach')

@section('title', 'Mes rendez-vous préliminaires')

@section('content')

@php
    $statusLabels = [
        'pending' => 'En attente',
        'in_review' => 'En cours de traitement',
        'alternative_proposed' => 'Nouvelle date proposée',
        'confirmed' => 'Confirmé',
        'rejected' => 'Refusé',
        'cancelled' => 'Annulé',
        'completed' => 'Terminé',
        'no_show' => 'Absence du bénéficiaire',
        'contact_pending' => 'Contact à effectuer',
        'contacted' => 'Bénéficiaire contacté',
        'closed' => 'Clôturé',
        'paused' => 'En pause',
        'not_required' => 'Non requis',
    ];

    $statusClasses = [
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'in_review' => 'bg-blue-50 text-blue-700 border-blue-200',
        'alternative_proposed' => 'bg-violet-50 text-violet-700 border-violet-200',
        'confirmed' => 'bg-primary-light text-primary-dark border-primary/20',
        'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
        'contact_pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'contacted' => 'bg-blue-50 text-blue-700 border-blue-200',
        'rejected' => 'bg-red-50 text-red-700 border-red-200',
        'cancelled' => 'bg-red-50 text-red-700 border-red-200',
        'no_show' => 'bg-orange-50 text-orange-700 border-orange-200',
        'closed' => 'bg-slate-100 text-slate-700 border-slate-200',
        'paused' => 'bg-slate-100 text-slate-600 border-slate-200',
        'not_required' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
@endphp

<div class="space-y-5">

    {{-- En-tête --}}
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-white p-5 shadow-sm md:flex-row md:items-center">
        <div>
            <h2 class="text-lg font-bold text-text">
                Mes rendez-vous préliminaires
            </h2>

            <p class="mt-1 text-xs text-muted">
                Consultez les demandes qui vous sont affectées, préparez les rencontres et renseignez leurs comptes rendus.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-primary/15 bg-primary-light px-4 py-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-primary">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>

            <div>
                <p class="text-[10px] font-semibold uppercase tracking-wide text-muted">
                    Rendez-vous affichés
                </p>
                <p class="text-lg font-extrabold text-primary-dark">
                    {{ $appointments->total() }}
                </p>
            </div>
        </div>
    </div>

    {{-- Recherche et filtres --}}
    <div class="rounded-2xl border border-border bg-white p-4 shadow-sm">
        <form action="{{ route('coach.preliminary-appointments.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-3 md:grid-cols-12">

            <div class="md:col-span-6">
                <label for="search" class="mb-1.5 block text-[11px] font-bold text-muted">
                    Rechercher un bénéficiaire
                </label>

                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nom, prénom, téléphone ou référence..."
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
            </div>

            <div class="md:col-span-4">
                <label for="status" class="mb-1.5 block text-[11px] font-bold text-muted">
                    Statut du rendez-vous
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-border bg-background px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                    <option value="">Tous les statuts</option>

                    @foreach($statusLabels as $status => $label)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-primary px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-dark">
                    Filtrer
                </button>

                <a href="{{ route('coach.preliminary-appointments.index') }}"
                   class="rounded-lg border border-border px-3 py-2.5 text-xs font-semibold text-muted transition hover:bg-background">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-border px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-sm font-bold text-text">
                    Rendez-vous affectés
                </h3>
                <p class="mt-1 text-[11px] text-muted">
                    Liste personnelle des demandes qui vous sont attribuées.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">

                <thead class="bg-background text-[10px] font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Coordonnées</th>
                        <th class="whitespace-nowrap px-5 py-3">Rendez-vous</th>
                        <th class="whitespace-nowrap px-5 py-3">Statut</th>
                        <th class="whitespace-nowrap px-5 py-3">Compte rendu</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border">

                    @forelse($appointments as $appointment)

                        @php
                            $beneficiary = $appointment->beneficiary;

                            $appointmentDate = $appointment->scheduled_start_at
                                ?? $appointment->proposed_start_at
                                ?? $appointment->alternative_start_at;

                            $status = $appointment->status;
                        @endphp

                        <tr class="transition hover:bg-primary-light/30">

                            <td class="px-5 py-4">
                                <p class="font-bold text-text">
                                    {{ $beneficiary?->last_name }}
                                    {{ $beneficiary?->first_name }}
                                </p>

                                <p class="mt-1 text-[10px] text-muted">
                                    Réf. {{ $beneficiary?->reference ?? 'Non renseignée' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-text">
                                <p>{{ $beneficiary?->phone ?? 'Téléphone non renseigné' }}</p>
                                <p class="mt-1 text-[10px] text-muted">
                                    {{ $beneficiary?->email ?? 'Aucun email' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($appointmentDate)
                                    <p class="font-semibold text-text">
                                        {{ $appointmentDate->format('d/m/Y') }}
                                    </p>

                                    <p class="mt-1 text-[10px] text-muted">
                                        {{ $appointmentDate->format('H:i') }}
                                        @if($appointment->scheduled_end_at)
                                            – {{ $appointment->scheduled_end_at->format('H:i') }}
                                        @endif
                                    </p>
                                @else
                                    <span class="text-muted">Date non planifiée</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-semibold {{ $statusClasses[$status] ?? 'border-border bg-background text-muted' }}">
                                    {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($appointment->meeting_outcome)
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-primary-dark">
                                        <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                        Enregistré
                                    </span>
                                @else
                                    <span class="text-[11px] text-muted">
                                        À renseigner
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('coach.preliminary-appointments.show', $appointment) }}"
                                   class="inline-flex items-center rounded-lg border border-primary/20 bg-primary-light px-3 py-2 text-[11px] font-semibold text-primary-dark transition hover:border-primary hover:bg-primary hover:text-white">
                                    Consulter
                                    <svg class="ml-1.5 h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-background text-muted">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <p class="mt-3 text-sm font-semibold text-text">
                                    Aucun rendez-vous trouvé
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Les demandes qui vous seront affectées apparaîtront ici.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-4">
            {{ $appointments->links() }}
        </div>

    </div>

</div>

@endsection
