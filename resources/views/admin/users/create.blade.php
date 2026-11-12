@extends('layouts.admin')

@section('title', 'Créer un utilisateur')

@section('content')
<div class="max-w-2xl mx-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-6">
    <h2 class="text-xl font-bold text-gray-900">Nouveau Compte Utilisateur</h2>

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Nom complet</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Adresse Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Rôle</label>
            <select name="role_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
                <option value="">Sélectionner un rôle</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Mot de passe</label>
            <input type="password" name="password" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-white">
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection