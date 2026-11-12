@extends('layouts.public') {{-- Utilise le layout public existant de la plateforme --}}

@section('title', 'Connexion à la plateforme')

@section('content')
<div class="relative z-10 mx-auto max-w-md px-4 pt-24 pb-16">

    {{-- En-tête --}}
    <div class="mb-8 text-center">
        <p class="mb-2 text-sm font-semibold text-indigo-600">
            Espace sécurisé
        </p>
        <h1 class="text-3xl font-bold text-gray-900">
            Connexion
        </h1>
        <p class="mt-2 text-sm text-gray-600">
            Accédez à votre espace administrateur, coach ou bénéficiaire.
        </p>
    </div>

    {{-- Carte du formulaire --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
        
        {{-- Affichage des erreurs globales de connexion --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700 border border-red-100">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Champ Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Adresse email
                </label>
                <div class="mt-1">
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           value="{{ old('email') }}"
                           class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm"
                           placeholder="votre@email.com">
                </div>
            </div>

            {{-- Champ Mot de passe --}}
            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Mot de passe
                    </label>
                    @if (Route::has('password.request'))
                        <div class="text-sm">
                            <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                Mot de passe oublié ?
                            </a>
                        </div>
                    @endif
                </div>
                <div class="mt-1">
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 sm:text-sm"
                           placeholder="••••••••">
                </div>
            </div>

            {{-- Se souvenir de moi --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" 
                           class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">
                        Se souvenir de moi
                    </label>
                </div>
            </div>

            {{-- Bouton de soumission --}}
            <div>
                <button type="submit" 
                        class="w-full flex justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Se connecter
                </button>
            </div>
        </form>

        {{-- Section informative pour la connexion par token global (optionnel / discret) --}}
        <div class="mt-8 border-t border-gray-100 pt-6 text-center">
            <p class="text-xs text-gray-500">
                Administrateurs : vous pouvez également utiliser votre lien de connexion direct par token global configuré dans les paramètres.
            </p>
        </div>

    </div>

</div>
@endsection