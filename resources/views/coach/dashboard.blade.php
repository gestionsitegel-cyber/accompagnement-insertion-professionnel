
@extends('layouts.coach')

@section('title', 'Tableau de bord Coach')

@section('content')
<div class="space-y-5">

    {{-- En-tête de bienvenue --}}
    <div class="rounded-md border border-border bg-white px-5 py-4 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="mb-1 text-[10px] font-bold uppercase tracking-[0.14em] text-primary">
                    Espace accompagnement
                </p>

                <h2 class="text-lg font-extrabold tracking-tight text-text">
                    Bienvenue, {{ Auth::user()->name }}
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Gérez votre portefeuille de bénéficiaires, planifiez vos actions de coaching et rédigez vos comptes rendus de rendez-vous.
                </p>
            </div>

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Grille des KPI du coach --}}
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

        {{-- Bénéficiaires actifs --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-muted">
                        Bénéficiaires assignés (Actifs)
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-text">
                        {{ $stats['active_beneficiaries'] }}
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

        {{-- Actions de coaching --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-muted">
                        Actions de coaching
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-primary">
                        {{ $stats['actions_done'] }}
                    </p>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </div>

            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-background">
                <div class="h-full w-full rounded-full bg-primary"></div>
            </div>
        </div>

        {{-- Comptes rendus --}}
        <div class="rounded-md border border-border bg-white p-4 shadow-sm transition duration-200 hover:shadow-md sm:col-span-2 lg:col-span-1">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-muted">
                        Comptes rendus rédigés
                    </p>

                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-primary-dark">
                        {{ $stats['followups_done'] }}
                    </p>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>

            <div class="mt-3 h-1 w-full overflow-hidden rounded-full bg-background">
                <div class="h-full w-full rounded-full bg-primary-dark"></div>
            </div>
        </div>

    </div>

    {{-- Portefeuille des bénéficiaires actifs --}}
    <div class="overflow-hidden rounded-md border border-border bg-white shadow-sm">

        {{-- En-tête de section --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-3.5">

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-primary">
                    Suivi opérationnel
                </p>

                <h3 class="mt-0.5 text-sm font-extrabold text-text">
                    Mon portefeuille de bénéficiaires
                </h3>
            </div>

            <a href="{{ route('coach.beneficiaries.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-primary/20 bg-primary-light px-3 py-2 text-xs font-bold text-primary transition duration-200 hover:bg-primary hover:text-white">

                Voir tout

                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 12h14m-7-7l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Cartes bénéficiaires --}}
        <div class="grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($activeAssignments as $assignment)

                <div class="flex flex-col justify-between rounded-md border border-border bg-background p-4 transition duration-200 hover:border-primary/40 hover:bg-white hover:shadow-sm">

                    <div>
                        <div class="flex items-start justify-between gap-2">

                            <h4 class="text-sm font-bold text-text">
                                {{ $assignment->beneficiary->first_name }} {{ $assignment->beneficiary->last_name }}
                            </h4>

                            <span class="inline-flex shrink-0 rounded-full border border-primary/20 bg-primary-light px-2 py-1 text-[10px] font-bold text-primary">
                                Actif
                            </span>

                        </div>

                        <div class="mt-3 space-y-1.5">

                            <p class="flex items-center gap-2 text-xs text-muted">
                                <svg class="h-3.5 w-3.5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M3 5a2 2 0 012-2h3.28a2 2 0 011.94 1.515l.49 1.96a2 2 0 01-.502 1.954L8.91 8.91a16.001 16.001 0 006.18 6.18l1.48-1.298a2 2 0 011.954-.502l1.96.49A2 2 0 0122 15.72V19a2 2 0 01-2 2h-1C10.163 21 3 13.837 3 5z"/>
                                </svg>

                                Téléphone : {{ $assignment->beneficiary->phone ?? 'Non renseigné' }}
                            </p>

                            <p class="flex items-center gap-2 text-xs text-muted">
                                <svg class="h-3.5 w-3.5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>

                                Assigné le : {{ $assignment->assigned_at?->format('d/m/Y') }}
                            </p>

                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-end border-t border-border pt-3">

                        <a href="{{ route('coach.beneficiaries.show', $assignment->beneficiary) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-primary transition duration-200 hover:text-primary-dark">

                            Consulter le dossier

                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-full flex flex-col items-center justify-center py-10 text-center">

                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-primary">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-text">
                        Aucun bénéficiaire n'est actuellement assigné à votre profil.
                    </p>

                </div>

            @endforelse

        </div>
    </div>

</div>
@endsection
