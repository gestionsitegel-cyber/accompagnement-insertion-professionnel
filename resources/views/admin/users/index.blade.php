@extends('layouts.admin')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="space-y-6">

    {{-- En-tête & Actions --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Utilisateurs de la Plateforme</h2>
            <p class="text-sm text-gray-600">Gérez les comptes administrateurs, les coachs et les bénéficiaires.</p>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                + Nouvel Utilisateur
            </a>
        </div>
    </div>

    {{-- Filtres & Recherche --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom ou email..." class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white w-full md:w-64">
            <select name="role" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">
                <option value="">Tous les rôles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="coach" {{ request('role') === 'coach' ? 'selected' : '' }}>Coach</option>
                <option value="beneficiary" {{ request('role') === 'beneficiary' ? 'selected' : '' }}>Bénéficiaire</option>
            </select>
            <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-semibold rounded-lg">Filtrer</button>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                <tr>
                    <th class="px-6 py-3">Nom</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Rôle(s)</th>
                    <th class="px-6 py-3">Date d'inscription</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @forelse($user->roles as $role)
                                    @php
                                        $roleColors = [
                                            'admin' => 'bg-purple-100 text-purple-800',
                                            'coach' => 'bg-blue-100 text-blue-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-1 font-semibold capitalize {{ $roleColors[$role->code] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="inline-flex rounded-full px-2.5 py-1 font-semibold bg-gray-100 text-gray-800">
                                        Aucun rôle
                                    </span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Modifier</a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Aucun utilisateur trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection