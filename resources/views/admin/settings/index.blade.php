@extends('layouts.admin')

@section('title', 'Paramètres & Token Global')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-1">
        <h2 class="text-xl font-bold text-gray-900">Paramètres de Sécurité & Accès</h2>
        <p class="text-sm text-gray-600">Gérez le token d'accès global requis pour l'utilisation des diagnostics sur la plateforme.</p>
    </div>

    {{-- Formulaire de modification du token --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Token d'accès global actuel</label>
                <div class="flex gap-2">
                    <input type="text" name="global_access_token" value="{{ old('global_access_token', $token) }}" required 
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-xs bg-gray-50 font-mono">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition whitespace-nowrap">
                        Enregistrer
                    </button>
                </div>
                @error('global_access_token')
                    <span class="text-red-600 text-[11px] mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </form>

        <div class="border-t border-gray-100 pt-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-900 block">Génération automatique</span>
                <p class="text-[11px] text-gray-500">Besoin d'un code robuste ? Générez une chaîne aléatoire sécurisée.</p>
            </div>
            
            <form action="{{ route('admin.settings.generate') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-semibold rounded-lg transition">
                    Générer un token aléatoire
                </button>
            </form>
        </div>
    </div>

</div>
@endsection