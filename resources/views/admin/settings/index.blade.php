@extends('layouts.admin')

@section('title', 'Paramètres & Token Global')

@section('content')
<div class="mx-auto max-w-2xl space-y-4">

    {{-- En-tête --}}
    <div class="space-y-1 rounded-2xl border border-border bg-white px-5 py-4 shadow-sm">
        <h2 class="text-lg font-bold text-text">Paramètres de Sécurité & Accès</h2>
        <p class="text-sm text-muted">
            Gérez le token d'accès global requis pour l'utilisation des diagnostics sur la plateforme.
        </p>
    </div>

    {{-- Formulaire de modification du token --}}
    <div class="space-y-5 rounded-2xl border border-border bg-white p-5 shadow-sm">

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-xs font-semibold text-text">
                    Token d'accès global actuel
                </label>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <input
                        type="text"
                        id="global_access_token"
                        name="global_access_token"
                        value="{{ old('global_access_token', $token) }}"
                        required
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs font-mono text-text focus:border-primary focus:ring-1 focus:ring-primary"
                    >

                    <button
                        type="submit"
                        class="shrink-0 whitespace-nowrap rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark"
                    >
                        Enregistrer
                    </button>
                </div>

                @error('global_access_token')
                    <span class="mt-1 block text-[11px] text-red-600">{{ $message }}</span>
                @enderror
            </div>
        </form>

        {{-- Génération automatique --}}
        <div class="flex flex-col items-start justify-between gap-3 border-t border-border pt-4 sm:flex-row sm:items-center">
            <div>
                <span class="block text-xs font-bold text-text">
                    Génération automatique
                </span>
                <p class="text-[11px] text-muted">
                    Besoin d'un code robuste ? Générez une chaîne aléatoire sécurisée.
                </p>
            </div>

            <form action="{{ route('admin.settings.generate') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="rounded-lg border border-border bg-background px-3 py-2 text-xs font-semibold text-text transition hover:border-primary hover:bg-primary-light hover:text-primary-dark"
                >
                    Générer un token aléatoire
                </button>
            </form>
        </div>
    </div>

    {{-- Lien d'accès à l'espace d'administration --}}
    <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

        <div>
            <h3 class="text-sm font-bold text-text">
                Lien d'accès à l'espace d'administration
            </h3>

            <p class="mt-1 text-xs leading-5 text-muted">
                Partagez ce lien avec les personnes autorisées à accéder à la plateforme.
                Le token sera automatiquement inclus dans le lien.
            </p>
        </div>

        @php
            $currentToken = old('global_access_token', $token);
            $adminAccessUrl = url('/login/' . urlencode($currentToken));
        @endphp

        <div class="space-y-2">
            <label class="block text-xs font-semibold text-text">
                Lien complet
            </label>

            <div class="flex flex-col gap-2 sm:flex-row">
                <input
                    type="text"
                    id="admin_access_url"
                    value="{{ $adminAccessUrl }}"
                    readonly
                    class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs font-mono text-text focus:border-primary focus:ring-1 focus:ring-primary"
                >

                <button
                    type="button"
                    onclick="copyAdminAccessLink()"
                    class="shrink-0 whitespace-nowrap rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark"
                >
                    <span id="copy_button_text">Copier le lien</span>
                </button>
            </div>

            <p id="copy_feedback" class="hidden text-xs font-medium text-primary-dark">
                Lien copié dans le presse-papiers.
            </p>
        </div>

        <div class="rounded-lg border border-primary/20 bg-primary-light px-3 py-3">
            <p class="text-[11px] leading-5 text-text">
                <span class="font-bold">Important :</span>
                ce lien contient le token d'accès. Transmettez-le uniquement aux personnes autorisées.
            </p>
        </div>

    </div>

</div>

{{-- Script de copie --}}
<script>
    function copyAdminAccessLink() {
        const input = document.getElementById('admin_access_url');
        const buttonText = document.getElementById('copy_button_text');
        const feedback = document.getElementById('copy_feedback');

        navigator.clipboard.writeText(input.value).then(() => {
            buttonText.textContent = 'Lien copié !';
            feedback.classList.remove('hidden');

            setTimeout(() => {
                buttonText.textContent = 'Copier le lien';
                feedback.classList.add('hidden');
            }, 2500);
        }).catch(() => {
            input.select();
            document.execCommand('copy');

            buttonText.textContent = 'Lien copié !';
            feedback.classList.remove('hidden');

            setTimeout(() => {
                buttonText.textContent = 'Copier le lien';
                feedback.classList.add('hidden');
            }, 2500);
        });
    }
</script>
@endsection