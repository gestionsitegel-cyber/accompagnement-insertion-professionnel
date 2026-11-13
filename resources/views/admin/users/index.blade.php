
@extends('layouts.admin')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="space-y-4">

    {{-- En-tête & Actions --}}
    <div class="flex flex-col items-start justify-between gap-3 rounded-2xl border border-border bg-white px-5 py-4 shadow-sm md:flex-row md:items-center">
        <div>
            <h2 class="text-lg font-bold text-text">Utilisateurs de la Plateforme</h2>
            <p class="text-sm text-muted">Gérez les comptes administrateurs, les coachs et les bénéficiaires.</p>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                + Nouvel Utilisateur
            </a>
        </div>
    </div>

    {{-- Filtres & Recherche --}}
    <div class="flex flex-col items-start justify-between gap-3 rounded-2xl border border-border bg-white p-4 shadow-sm md:flex-row md:items-center">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex w-full flex-col gap-2 sm:flex-row md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom ou email..." class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary md:w-64">
            <select name="role" class="rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="">Tous les rôles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="coach" {{ request('role') === 'coach' ? 'selected' : '' }}>Coach</option>
                <option value="beneficiary" {{ request('role') === 'beneficiary' ? 'selected' : '' }}>Bénéficiaire</option>
            </select>
            <button type="submit" class="rounded-lg bg-primary-dark px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary">
                Filtrer
            </button>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">
                <thead class="bg-background font-bold uppercase text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Nom</th>
                        <th class="whitespace-nowrap px-5 py-3">Email</th>
                        <th class="whitespace-nowrap px-5 py-3">Rôle(s)</th>
                        <th class="whitespace-nowrap px-5 py-3">Date d'inscription</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @forelse($users as $user)
                        <tr class="transition hover:bg-background">
                            <td class="whitespace-nowrap px-5 py-3 font-bold text-text">{{ $user->name }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-muted">{{ $user->email }}</td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($user->roles as $role)
                                        @php
                                            $roleColors = [
                                                'admin' => 'bg-purple-100 text-purple-800',
                                                'coach' => 'bg-blue-100 text-blue-800',
                                            ];
                                        @endphp
                                        <span class="inline-flex rounded-full px-2.5 py-1 font-semibold capitalize {{ $roleColors[$role->code] ?? 'bg-background text-muted' }}">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="inline-flex rounded-full bg-background px-2.5 py-1 font-semibold text-muted">
                                            Aucun rôle
                                        </span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-muted">{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-primary-dark transition hover:text-primary">Modifier</a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-600 transition hover:text-red-900">Supprimer</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-muted">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-3">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection
