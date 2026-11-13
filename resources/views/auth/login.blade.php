
@extends('layouts.public')

@section('title', 'Connexion à la plateforme')

@section('content')

<div class="relative z-10 mx-auto flex min-h-[calc(100svh-5rem)] max-w-md flex-col justify-center px-4 py-5">

    {{-- =========================================
         EN-TÊTE
    ========================================== --}}

    <div class="mb-4 text-center">

        <div class="mx-auto mb-2 flex h-9 w-9 items-center justify-center rounded-xl bg-primary-light text-primary-dark">

            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM5 20a7 7 0 0114 0M19 10v4m-2-2h4"/>
            </svg>

        </div>

        <p class="mb-1 text-xs font-bold uppercase tracking-[0.15em] text-primary">
            Espace sécurisé
        </p>

        <h1 class="text-2xl font-extrabold tracking-tight text-text sm:text-3xl">
            Connexion
        </h1>

        <p class="mt-2 text-sm leading-6 text-muted">
            Accédez à votre espace administrateur, coach ou bénéficiaire.
        </p>

    </div>


    {{-- =========================================
         CARTE DU FORMULAIRE
    ========================================== --}}

    <div class="rounded-2xl border border-border bg-white p-4 shadow-sm sm:p-5">

        {{-- Affichage des erreurs globales de connexion --}}

        @if ($errors->any())

            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                <ul class="list-disc space-y-1 pl-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form action="{{ route('login') }}" method="POST" class="space-y-3">

            @csrf


            {{-- =========================================
                 CHAMP EMAIL
            ========================================== --}}

            <div>

                <label for="email" class="mb-1.5 block text-sm font-semibold text-text">
                    Adresse email
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    required
                    value="{{ old('email') }}"
                    class="block w-full rounded-xl border border-border bg-white px-3.5 py-2.5 text-sm text-text placeholder:text-muted/70 shadow-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                    placeholder="votre@email.com"
                >

            </div>


            {{-- =========================================
                 CHAMP MOT DE PASSE
            ========================================== --}}

            <div>

                <div class="mb-1.5 flex items-center justify-between gap-2">

                    <label for="password" class="block text-sm font-semibold text-text">
                        Mot de passe
                    </label>

                    @if (Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="text-xs font-semibold text-primary transition hover:text-primary-dark"
                        >
                            Mot de passe oublié ?
                        </a>

                    @endif

                </div>

                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="block w-full rounded-xl border border-border bg-white px-3.5 py-2.5 text-sm text-text placeholder:text-muted/70 shadow-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15"
                    placeholder="••••••••"
                >

            </div>


            {{-- =========================================
                 SE SOUVENIR DE MOI
            ========================================== --}}

            <div class="flex items-center justify-between pt-1">

                <label for="remember" class="flex cursor-pointer items-center gap-2.5">

                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-border text-primary focus:ring-primary/30"
                    >

                    <span class="text-sm font-medium text-text">
                        Se souvenir de moi
                    </span>

                </label>

            </div>


            {{-- =========================================
                 BOUTON DE SOUMISSION
            ========================================== --}}

            <div class="pt-2">

                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/30 focus:ring-offset-2"
                >

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-4-4l4-4m0 0l-4-4m4 4H3"/>
                    </svg>

                    Se connecter

                </button>

            </div>

        </form>


        {{-- =========================================
             INFORMATION CONNEXION PAR TOKEN
        ========================================== --}}

        <div class="mt-4 border-t border-border pt-3 text-center">

            <div class="mx-auto mb-2 flex h-8 w-8 items-center justify-center rounded-lg bg-background text-muted">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4"/>
                </svg>

            </div>

            <p class="text-xs leading-5 text-muted">
                Administrateurs : vous pouvez également utiliser votre lien de connexion direct par token global configuré dans les paramètres.
            </p>

        </div>

    </div>

</div>

@endsection
