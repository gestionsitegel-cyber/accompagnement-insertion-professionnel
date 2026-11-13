
@extends('layouts.admin')

@section('title', 'Créer un utilisateur')

@section('content')
<div class="mx-auto max-w-2xl space-y-5 rounded-2xl border border-border bg-white p-5 shadow-sm">

    <h2 class="border-b border-border pb-3 text-lg font-bold text-text">Nouveau Compte Utilisateur</h2>

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Nom complet</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Adresse Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Rôle</label>
            <select name="role_id" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="">Sélectionner un rôle</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Mot de passe</label>
            <input type="password" name="password" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div class="flex justify-end gap-2 border-t border-border pt-4">
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-border bg-background px-4 py-2 text-xs font-semibold text-text transition hover:bg-primary-light hover:text-primary-dark">
                Annuler
            </a>
            <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
