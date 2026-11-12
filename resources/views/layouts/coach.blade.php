<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Coach') - Plateforme Entrepreneuriale</title>
    <!-- Tailwind CSS (via Vite ou CDN selon ta configuration) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">

    <div class="min-h-full flex">
        
        {{-- Sidebar de navigation pour le Coach --}}
        <aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-white border-r border-gray-200 z-30">
            <div class="flex-1 flex flex-col min-h-0 pt-5 pb-4">
                {{-- Logo / Titre de l'espace --}}
                <div class="flex items-center flex-shrink-0 px-6 mb-6">
                    <span class="text-xl font-bold text-gray-900">
                        Coach<span class="text-indigo-600">Space</span>
                    </span>
                </div>

                {{-- Menu de navigation --}}
                <nav class="mt-5 flex-1 px-3 space-y-1">
                    {{-- Tableau de bord du coach --}}
                    <a href="{{ route('coach.dashboard') }}" 
                       class="{{ request()->routeIs('coach.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('coach.dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Tableau de bord
                    </a>

                    {{-- Mes Bénéficiaires / Portefeuille --}}
                    <a href="{{ route('coach.beneficiaries.index') }}" 
                       class="{{ request()->routeIs('coach.beneficiaries*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('coach.beneficiaries*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Mes Bénéficiaires
                    </a>

                    {{-- Actions de Coaching --}}
                    <a href="{{ route('coach.actions.index') }}" 
                       class="{{ request()->routeIs('coach.actions*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('coach.actions*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        Actions de Coaching
                    </a>

                    {{-- Comptes rendus de suivi (FollowUps) --}}
                    <a href="{{ route('coach.followups.index') }}" 
                       class="{{ request()->routeIs('coach.followups*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('coach.followups*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Comptes Rendus (Suivis)
                    </a>

                    {{-- Rapports --}}
                    <a href="{{ route('coach.reports.index') }}" 
                    class="{{ request()->routeIs('coach.reports*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('coach.reports*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Rapports 
                    </a>
                </nav>
            </div>

            {{-- Bas de sidebar : Profil & Déconnexion --}}
            <div class="flex-shrink-0 flex border-t border-gray-200 p-4">
                <div class="flex items-center w-full justify-between">
                    <div>
                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name ?? 'Mon Coach' }}</p>
                        <p class="text-xs text-gray-500 capitalize">Conseiller / Coach</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 rounded-lg transition" title="Se déconnecter">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Contenu principal --}}
        <div class="md:pl-64 flex flex-col flex-1">
            {{-- Topbar / Header --}}
            <header class="sticky top-0 z-20 flex h-16 bg-white border-b border-gray-200 px-6 items-center justify-between">
                <h1 class="text-lg font-bold text-gray-900">
                    @yield('title', 'Tableau de bord Coach')
                </h1>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        Espace Accompagnement
                    </span>
                </div>
            </header>

            {{-- Corps de la page avec gestion des alertes flash --}}
            <main class="flex-1 py-8 px-6">
                <div class="max-w-6xl mx-auto">
                    @if(session('success'))
                        <div class="mb-6 rounded-xl bg-green-50 border border-green-100 p-4 text-sm text-green-700 flex items-center justify-between">
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 rounded-xl bg-red-50 border border-red-100 p-4 text-sm text-red-700 flex items-center justify-between">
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