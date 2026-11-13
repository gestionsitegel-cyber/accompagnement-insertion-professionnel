
@extends('layouts.admin')

@section('title', 'Tableau de bord Administrateur')

@section('content')
<div class="space-y-5">

    {{-- En-tête de bienvenue --}}
    <div class="rounded-md border border-border bg-white px-5 py-4 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>
                <p class="mb-1 text-[10px] font-bold uppercase tracking-[0.14em] text-primary">
                    Pilotage et administration
                </p>

                <h2 class="text-lg font-extrabold tracking-tight text-text">
                    Bienvenue dans l'espace d'administration
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Pilotez l'activité de la plateforme, suivez l'instruction des dossiers et gérez l'affectation des coachs.
                </p>
            </div>

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-10h8V3h-8v8z"/>
                </svg>
            </div>

        </div>
    </div>

    {{-- Grille des KPI (Statistiques) --}}
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Bénéficiaires inscrits --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">

                <div>
                    <p class="text-xs font-semibold text-muted">
                        Bénéficiaires inscrits
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-text">
                        {{ $stats['total_beneficiaries'] }}
                    </p>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>

            </div>

            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-background">
                <div class="h-full w-full rounded-full bg-primary"></div>
            </div>
        </div>

        {{-- Dossiers à instruire --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">

                <div>
                    <p class="text-xs font-semibold text-muted">
                        Dossiers à instruire
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-primary">
                        {{ $stats['pending_dossiers'] }}
                    </p>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>

            </div>

            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-background">
                <div class="h-full w-full rounded-full bg-primary"></div>
            </div>
        </div>

        {{-- Dossiers en examen --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">

                <div>
                    <p class="text-xs font-semibold text-muted">
                        Dossiers en examen
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-primary-dark">
                        {{ $stats['under_review_dossiers'] }}
                    </p>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary-dark">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

            </div>

            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-background">
                <div class="h-full w-full rounded-full bg-primary-dark"></div>
            </div>
        </div>

        {{-- Affectations actives --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">

                <div>
                    <p class="text-xs font-semibold text-muted">
                        Affectations actives
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-primary">
                        {{ $stats['active_assignments'] }}
                    </p>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M16 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM8 11c1.657 0 3-1.343 3-3S9.657 5 8 5 5 6.343 5 8s1.343 3 3 3zm8 2c-2.21 0-4 1.79-4 4v2h8v-2c0-2.21-1.79-4-4-4zM8 13c-2.21 0-4 1.79-4 4v2h8v-2c0-2.21-1.79-4-4-4z"/>
                    </svg>
                </div>

            </div>

            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-background">
                <div class="h-full w-full rounded-full bg-primary"></div>
            </div>
        </div>

    </div>

    {{-- Section : Derniers dossiers administratifs reçus --}}
    <div class="overflow-hidden rounded-md border border-border bg-white shadow-sm">

        {{-- En-tête de section --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-3.5">

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-primary">
                    Gestion des dossiers
                </p>

                <h3 class="mt-0.5 text-sm font-extrabold text-text">
                    Derniers dossiers administratifs transmis
                </h3>
            </div>

            <a href="{{ route('admin.dossiers.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-primary/20 bg-primary-light px-3 py-2 text-xs font-bold text-primary transition duration-200 hover:bg-primary hover:text-white">

                Voir tout

                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 12h14m-7-7l7 7-7 7"/>
                </svg>
            </a>

        </div>

        {{-- Tableau des dossiers --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-background text-[10px] font-bold uppercase tracking-[0.1em] text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-4 py-3">Type de Parcours</th>
                        <th class="whitespace-nowrap px-4 py-3">Date de transmission</th>
                        <th class="whitespace-nowrap px-4 py-3">Statut</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border text-muted">

                    @forelse ($recentDossiers as $dossier)

                        <tr class="transition duration-150 hover:bg-background/80">

                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-text">
                                {{ $dossier->journey?->beneficiary?->first_name }} {{ $dossier->journey?->beneficiary?->last_name }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-xs">
                                {{ ucfirst(str_replace('_', ' ', $dossier->journey?->journey_type)) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-xs">
                                {{ $dossier->transmitted_at?->format('d/m/Y à H:i') ?? 'Aucun' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                @php
                                    $badges = [
                                        'transmitted' => 'bg-primary-light text-primary',
                                        'under_review' => 'bg-primary-light text-primary-dark',
                                        'additional_information_requested' => 'bg-orange-50 text-orange-700',
                                        'processed' => 'bg-green-50 text-green-700',
                                    ];
                                @endphp

                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $badges[$dossier->status] ?? 'bg-background text-muted' }}">
                                    {{ ucfirst(str_replace('_', ' ', $dossier->status)) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <a href="#"
                                   class="inline-flex items-center gap-1 text-xs font-bold text-primary transition duration-200 hover:text-primary-dark">

                                    Instruire

                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M5 12h14m-7-7l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm italic text-muted">
                                Aucun dossier administratif transmis pour le moment.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
