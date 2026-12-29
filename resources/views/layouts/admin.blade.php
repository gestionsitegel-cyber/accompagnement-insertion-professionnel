
<!DOCTYPE html>
<html lang="fr" class="h-full bg-background">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration') - Plateforme Entrepreneuriale</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-full bg-background font-sans text-text antialiased">

    <div class="min-h-screen">

        {{-- =========================================
             SIDEBAR ADMINISTRATION
        ========================================== --}}

        <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-border bg-white md:flex">

            {{-- Logo --}}
            <div class="relative flex h-16 shrink-0 items-center border-b border-border px-5">
                <span class="text-lg font-extrabold tracking-tight text-text">
                    Admin<span class="text-primary">Space</span>
                </span>

                <div class="absolute bottom-0 left-5 right-5 h-[2px] rounded-full bg-gradient-to-r from-primary to-primary-light"></div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">

                {{-- Tableau de bord --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>

                    Tableau de bord
                </a>

                {{-- Diagnostics --}}
                <div class="px-3 pb-1 pt-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">
                        Diagnostics
                    </p>
                </div>

                {{-- Orientation --}}
                <a href="{{ route('admin.orientation.index') }}"
                   class="{{ request()->routeIs('admin.orientation*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.orientation*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>

                    Orientation
                </a>


                                {{-- Questionnaire 2A – Insertion professionnelle --}}
                <a href="{{ route('admin.insertion-professionnelle-2a.index') }}"
                   class="{{ request()->routeIs('admin.insertion-professionnelle-2a.*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.insertion-professionnelle-2a.*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>

                    2A – Insertion professionnelle
                </a>

                {{-- Questionnaire 2B – Porteur de projet --}}
                <a href="{{ route('admin.porteur-projet-2b.index') }}"
                   class="{{ request()->routeIs('admin.porteur-projet-2b.*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.porteur-projet-2b.*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>

                    2B – Porteur de projet
                </a>

                {{-- Questionnaire 2C – Entreprise en activité --}}
                <a href="{{ route('admin.entreprise-activite-2c.index') }}"
                   class="{{ request()->routeIs('admin.entreprise-activite-2c.*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.entreprise-activite-2c.*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 21h18M5 21V7l8-4v18m-4-14h.01M9 11h.01M9 15h.01M13 11h.01M13 15h.01M17 21v-8h4v8"/>
                    </svg>

                    2C – Entreprise en activité
                </a>

                {{-- Professionnel --}}
                <a href="{{ route('admin.professional.index') }}"
                   class="{{ request()->routeIs('admin.professional*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.professional*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>

                    Professionnel
                </a>

                {{-- Primo-Entrepreneur --}}
                <a href="{{ route('admin.primo.index') }}"
                   class="{{ request()->routeIs('admin.primo*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.primo*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>

                    Primo-Entrepreneur
                </a>

                {{-- Business 360 --}}
                <a href="{{ route('admin.business360.index') }}"
                   class="{{ request()->routeIs('admin.business360*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-1.5 text-[13px] font-medium transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.business360*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>

                    Business 360°
                </a>

                {{-- Administration --}}
                <div class="px-3 pb-1 pt-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">
                        Administration
                    </p>
                </div>

                {{-- Utilisateurs --}}
                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.users*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>

                    Gestion des Utilisateurs
                </a>

                {{-- Dossiers --}}
                <a href="{{ route('admin.dossiers.index') }}"
                   class="{{ request()->routeIs('admin.dossiers*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.dossiers*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>

                    Dossiers Administratifs
                </a>


{{-- Testimonials --}}
<a href="{{ route('admin.feedbacks.index') }}"
   class="{{ request()->routeIs('admin.feedbacks*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.feedbacks*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8 10h8m-8 4h5m-9 7 3.5-3.5A9 9 0 1 1 21 12a9 9 0 0 1-9 9H4z"/>
    </svg>

    Témoignages
</a>




                {{-- Coachs --}}
                <a href="{{ route('admin.coaches.index') }}"
                   class="{{ request()->routeIs('admin.coaches*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.coaches*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>

                    Coachs & Affectations
                </a>

                {{-- Paramètres --}}
                <a href="{{ route('admin.settings.index') }}"
                   class="{{ request()->routeIs('admin.settings*') ? 'bg-primary-light text-primary' : 'text-muted hover:bg-background hover:text-text' }} group flex items-center gap-3 rounded-lg border border-transparent px-3 py-2 text-sm font-semibold transition duration-200">

                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.settings*') ? 'text-primary' : 'text-muted group-hover:text-text' }}"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31.826-2.37 2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-2.37 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>

                    Paramètres & Token
                </a>

            </nav>

            
            {{-- Profil et déconnexion --}}
            <div class="shrink-0 border-t border-border bg-white px-4 py-3">

                <div class="flex items-center justify-between gap-3">

                    <a href="{{ route('admin.profile.edit') }}"
                    class="group min-w-0 flex-1 rounded-lg transition hover:bg-background">

                        <p class="truncate text-sm font-bold text-text group-hover:text-primary">
                            {{ Auth::user()->name ?? 'Administrateur' }}
                        </p>

                        <p class="truncate text-[11px] text-muted capitalize">
                            @if(method_exists(Auth::user(), 'roles'))
                                {{ Auth::user()->roles->pluck('name')->implode(', ') ?: 'Admin' }}
                            @else
                                {{ Auth::user()->role ?? 'Admin' }}
                            @endif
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
                        GEL Sud Bénin · Pilotage de la plateforme
                    </p>

                    <h1 class="truncate text-base font-bold tracking-tight text-text">
                        @yield('title', 'Tableau de bord')
                    </h1>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2 rounded-full border border-primary/15 bg-primary-light px-3 py-1.5 text-[11px] font-bold text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    Mode Administration
                </span>

            </header>

            {{-- Contenu --}}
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
