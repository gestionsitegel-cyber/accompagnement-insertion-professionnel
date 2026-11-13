
@extends('layouts.admin')

@section('title', 'Modifier l’utilisateur')

@section('content')
<div class="mx-auto max-w-2xl space-y-5 rounded-2xl border border-border bg-white p-5 shadow-sm">

    <h2 class="border-b border-border pb-3 text-lg font-bold text-text">Modifier : {{ $user->name }}</h2>

    @php
        $isAdmin = $user->hasRole('admin');
    @endphp

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Nom complet</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Adresse Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Rôle</label>

            @if($isAdmin)
                {{-- Si c'est un admin, le select est désactivé visuellement et on passe l'ID en hidden --}}
                <select disabled class="w-full cursor-not-allowed rounded-lg border border-border bg-background px-3 py-2 text-xs text-muted">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ ($user->roles->first()?->id == $role->id) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="role_id" value="{{ $user->roles->first()?->id }}">
                <p class="mt-1 text-[11px] text-amber-600">Le rôle administrateur ne peut pas être modifié depuis cette interface.</p>
            @else
                {{-- Pour les autres utilisateurs, le choix reste totalement actif --}}
                <select name="role_id" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="">Sélectionner un rôle</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ (old('role_id', $user->roles->first()?->id) == $role->id) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Mot de passe (Laisser vide pour ne pas modifier)</label>
            <input type="password" name="password" class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-text">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div class="flex justify-end gap-2 border-t border-border pt-4">
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-border bg-background px-4 py-2 text-xs font-semibold text-text transition hover:bg-primary-light hover:text-primary-dark">
                Annuler
            </a>
            <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
