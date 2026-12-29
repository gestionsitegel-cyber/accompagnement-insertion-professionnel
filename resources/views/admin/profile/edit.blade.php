 @extends('layouts.admin')

@section('title', 'Mon profil')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- En-tête --}}
    <div>
        <h2 class="text-xl font-bold text-text">Mon profil</h2>
        <p class="mt-1 text-sm text-muted">
            Consultez et mettez à jour les informations de votre compte administrateur.
        </p>
    </div>

    {{-- Informations personnelles --}}
    <div class="rounded-2xl border border-border bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-6 border-b border-border pb-4">
            <h3 class="text-sm font-bold text-text">Informations personnelles</h3>
            <p class="mt-1 text-xs text-muted">
                Ces informations sont associées à votre compte.
            </p>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-text">
                    Nom complet
                </label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    autocomplete="name"
                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-text">
                    Adresse e-mail
                </label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="email"
                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="mb-1.5 block text-sm font-semibold text-text">
                    Téléphone
                </label>
                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    value="{{ old('phone', $user->phone) }}"
                    maxlength="30"
                    autocomplete="tel"
                    placeholder="Votre numéro de téléphone"
                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mot de passe --}}
            <div class="border-t border-border pt-5">
                <h3 class="text-sm font-bold text-text">Modifier le mot de passe</h3>
                <p class="mt-1 text-xs text-muted">
                    Laissez ces champs vides si vous ne souhaitez pas modifier votre mot de passe.
                </p>
            </div>

            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-semibold text-text">
                    Mot de passe actuel
                </label>
                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    autocomplete="current-password"
                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                @error('current_password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-text">
                    Nouveau mot de passe
                </label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-text">
                    Confirmer le nouveau mot de passe
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-border bg-white px-4 py-3 text-sm text-text outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
            </div>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 border-t border-border pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-xl border border-border px-5 py-3 text-center text-sm font-semibold text-muted transition hover:bg-background hover:text-text">
                    Annuler
                </a>

                <button type="submit"
                        class="rounded-xl bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary-dark">
                    Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>

</div>
@endsection