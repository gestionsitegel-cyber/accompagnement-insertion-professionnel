@extends('layouts.admin')

@section('title', 'Modifier l’utilisateur')

@section('content')
<div class="max-w-2xl mx-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-6">
    <h2 class="text-xl font-bold text-gray-900">Modifier : {{ $user->name }}</h2>

    @php
        $isAdmin = $user->hasRole('admin');
    @endphp

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Nom complet</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Adresse Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Rôle</label>
            
            @if($isAdmin)
                {{-- Si c'est un admin, le select est désactivé visuellement et on passe l'ID en hidden --}}
                <select disabled class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-gray-100 text-gray-500 cursor-not-allowed">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ ($user->roles->first()?->id == $role->id) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="role_id" value="{{ $user->roles->first()?->id }}">
                <p class="text-[11px] text-amber-600 mt-1">Le rôle administrateur ne peut pas être modifié depuis cette interface.</p>
            @else
                {{-- Pour les autres utilisateurs, le choix reste totalement actif --}}
                <select name="role_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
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
            <label class="block text-xs font-semibold text-gray-700 mb-1">Mot de passe (Laisser vide pour ne pas modifier)</label>
            <input type="password" name="password" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection