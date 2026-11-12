<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration') - Plateforme Entrepreneuriale</title>
    <!-- Tailwind CSS (via Vite ou CDN selon ta configuration) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">

    <div class="min-h-full flex">
        
        {{-- Sidebar de navigation --}}
        <aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-white border-r border-gray-200 z-30">
            <div class="flex-1 flex flex-col min-h-0 pt-5 pb-4">
                {{-- Logo / Titre de l'espace --}}
                <div class="flex items-center flex-shrink-0 px-6 mb-6">
                    <span class="text-xl font-bold text-gray-900">
                        Admin<span class="text-indigo-600">Space</span>
                    </span>
                </div>

                {{-- Menu de navigation --}}
                <nav class="mt-2 flex-1 px-3 space-y-1.5 overflow-y-auto">
                    {{-- Tableau de bord / Accueil Admin --}}
                    <a href="{{ route('admin.dashboard') }}" 
                       class="{{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Tableau de bord
                    </a>

                    {{-- Groupe : Gestion des Diagnostics (Les 4 modules) --}}
                    <div class="pt-3 pb-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400">Diagnostics</p>
                    </div>

                    {{-- 1. Orientation Diagnostic --}}
                    <a href="{{ route('admin.orientation.index') }}" 
                       class="{{ request()->routeIs('admin.orientation*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition">
                        <svg class="mr-3 h-4 w-4 {{ request()->routeIs('admin.orientation*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        Orientation
                    </a>

                    {{-- 2. Diagnostic Professionnel --}}
                    <a href="{{ route('admin.professional.index') }}" 
                       class="{{ request()->routeIs('admin.professional*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition">
                        <svg class="mr-3 h-4 w-4 {{ request()->routeIs('admin.professional*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Professionnel
                    </a>

                    {{-- 3. Primo-Entrepreneur --}}
                    <a href="{{ route('admin.primo.index') }}" 
                       class="{{ request()->routeIs('admin.primo*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition">
                        <svg class="mr-3 h-4 w-4 {{ request()->routeIs('admin.primo*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Primo-Entrepreneur
                    </a>

                    {{-- 4. Business 360° --}}
                    <a href="{{ route('admin.business360.index') }}" 
                       class="{{ request()->routeIs('admin.business360*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition">
                        <svg class="mr-3 h-4 w-4 {{ request()->routeIs('admin.business360*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                        </svg>
                        Business 360°
                    </a>

                    {{-- Groupe : Gestion Générale --}}
                    <div class="pt-3 pb-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-gray-400">Administration</p>
                    </div>

                    {{-- Gestion des Utilisateurs --}}
                    <a href="{{ route('admin.users.index') }}" 
                       class="{{ request()->routeIs('admin.users*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.users*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Gestion des Utilisateurs
                    </a>

                    {{-- Gestion des Dossiers Administratifs --}}
                    <a href="{{ route('admin.dossiers.index') }}" 
                       class="{{ request()->routeIs('admin.dossiers*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dossiers*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Dossiers Administratifs
                    </a>

                    {{-- Gestion des Coachs & Affectations --}}
                    <a href="{{ route('admin.coaches.index') }}" 
                       class="{{ request()->routeIs('admin.coaches*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.coaches*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Coachs & Affectations
                    </a>

                    {{-- Paramètres généraux & Token Global --}}
                    <a href="{{ route('admin.settings.index') }}" 
                       class="{{ request()->routeIs('admin.settings*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }} group flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.settings*') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Paramètres & Token
                    </a>
                </nav>
            </div>

            {{-- Bas de sidebar : Profil & Déconnexion --}}
            <div class="flex-shrink-0 flex border-t border-gray-200 p-4">
                <div class="flex items-center w-full justify-between">
                    <div>
                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name ?? 'Administrateur' }}</p>
                        <p class="text-xs text-gray-500 capitalize">
                            @if(method_exists(Auth::user(), 'roles'))
                                {{ Auth::user()->roles->pluck('name')->implode(', ') ?: 'Admin' }}
                            @else
                                {{ Auth::user()->role ?? 'Admin' }}
                            @endif
                        </p>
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
            {{-- Topbar mobile / Header --}}
            <header class="sticky top-0 z-20 flex h-16 bg-white border-b border-gray-200 px-6 items-center justify-between">
                <h1 class="text-lg font-bold text-gray-900">
                    @yield('title', 'Tableau de bord')
                </h1>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        Mode Administration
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