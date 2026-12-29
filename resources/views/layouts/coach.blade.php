
<!DOCTYPE html>
<html lang="fr" class="h-full bg-background">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Coach') - Plateforme Entrepreneuriale</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@stack('scripts')
<body class="min-h-full bg-background font-sans text-text antialiased">

    <div class="min-h-screen">

        {{-- =========================================
             SIDEBAR ESPACE COACH
        ========================================== --}}

        <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-border bg-white md:flex">

            {{-- Logo / Titre --}}
            <div class="relative flex h-16 shrink-0 items-center border-b border-border px-5">
                <span class="text-lg font-extrabold tracking-tight text-text">
                    Coach<span class="text-primary">Space</span>
                </span>

                <div class="absolute bottom-0 left-5 right-5 h-[2px] rounded-full bg-gradient-to-r from-primary to-primary-light"></div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">

                {{-- Tableau de bord --}}
                <a href="{{ route('coach.dashboard') }}"
                   class="{{ request()->routeIs('coach.dashboard') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('coach.dashboard') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2v-2z"/>
                    </svg>

                    Tableau de bord
                </a>


                {{-- Mes bénéficiaires --}}
                <a href="{{ route('coach.beneficiaries.index') }}"
                   class="{{ request()->routeIs('coach.beneficiaries*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('coach.beneficiaries*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>

                    Mes Bénéficiaires
                </a>



                {{-- Évaluations diagnostiques --}}
                <a href="{{ route('coach.diagnostics.index') }}"
                class="{{ request()->routeIs('coach.diagnostics.*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('coach.diagnostics.*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 14l2 2 4-4"/>
                    </svg>

                    Évaluations diagnostiques
                </a>


                

                {{-- Actions de coaching --}}
                <a href="{{ route('coach.actions.index') }}"
                   class="{{ request()->routeIs('coach.actions*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('coach.actions*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>

                    Actions de Coaching
                </a>

                {{-- Comptes rendus de suivi --}}
                <a href="{{ route('coach.followups.index') }}"
                   class="{{ request()->routeIs('coach.followups*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('coach.followups*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>

                    Comptes Rendus (Suivis)
                </a>

                {{-- Rapports --}}
                <a href="{{ route('coach.reports.index') }}"
                   class="{{ request()->routeIs('coach.reports*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('coach.reports*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>

                    Rapports
                </a>

            </nav>


            {{-- =========================================
                PROFIL ET DÉCONNEXION
            ========================================== --}}

            <div class="shrink-0 border-t border-border bg-white px-4 py-3">

                <div class="flex items-center justify-between gap-3">

                    <a href="{{ route('coach.profile.edit') }}"
                    class="group min-w-0 flex-1 rounded-lg transition hover:bg-background">

                        <p class="truncate text-sm font-bold text-text group-hover:text-primary">
                            {{ Auth::user()->name ?? 'Mon Coach' }}
                        </p>

                        <p class="truncate text-[11px] text-muted">
                            Conseiller / Coach
                        </p>

                        <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-semibold text-primary">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536M4 20l4.5-1 11-11a2.5 2.5 0 00-3.536-3.536l-11 11L4 20z"/>
                            </svg>
                            Mon profil
                        </span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="rounded-lg p-2 text-muted transition duration-200 hover:bg-red-50 hover:text-red-600"
                                title="Se déconnecter">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>

                        </button>
                    </form>

                </div>
            </div>


        </aside>

        {{-- =========================================
             CONTENU PRINCIPAL
        ========================================== --}}

        <div class="flex min-h-screen flex-col md:pl-64">

            {{-- Header --}}
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-border bg-white px-5 sm:px-7">

                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-muted">
                        GEL Sud Bénin · Suivi et accompagnement
                    </p>

                    <h1 class="truncate text-base font-bold tracking-tight text-text">
                        @yield('title', 'Tableau de bord Coach')
                    </h1>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-primary/15 bg-primary-light px-3 py-1.5 text-[11px] font-bold text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    Espace Accompagnement
                </span>

            </header>

            {{-- Corps de la page --}}
            <main class="flex-1 bg-background px-4 py-5 sm:px-6 sm:py-6 lg:px-7">

                <div class="mx-auto max-w-7xl">

                    {{-- Message de succès --}}
                    @if(session('success'))
                        <div class="mb-4 flex items-center justify-between rounded-xl border border-primary/20 bg-primary-light px-4 py-3 text-sm font-medium text-primary">
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Message d'erreur --}}
                    @if(session('error'))
                        <div class="mb-4 flex items-center justify-between rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('content')

                </div>

            </main>

        </div>

    </div>

</body>
</html>
