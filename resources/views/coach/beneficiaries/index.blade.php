@extends('layouts.coach') {{-- Ou layouts.coach selon ton layout global --}}

@section('title', 'Mes Bénéficiaires Assignés')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Mes Bénéficiaires</h2>
            <p class="text-sm text-gray-600">Liste des porteurs de projets et bénéficiaires sous votre accompagnement.</p>
        </div>

        <form action="{{ route('coach.beneficiaries.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, téléphone..." class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white w-full md:w-64">
            <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-semibold rounded-lg">Filtrer</button>
        </form>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                <tr>
                    <th class="px-6 py-3">Bénéficiaire</th>
                    <th class="px-6 py-3">Téléphone / Email</th>
                    <th class="px-6 py-3">Entreprise / Projet</th>
                    <th class="px-6 py-3">Statut</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($beneficiaries as $beneficiary)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $beneficiary->last_name }} {{ $beneficiary->first_name }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $beneficiary->phone }}<br>
                            <span class="text-gray-400">{{ $beneficiary->email }}</span>
                        </td>
                        <td class="px-6 py-4">
                            {{ $beneficiary->entreprise->name ?? 'Aucune entreprise enregistrée' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 font-semibold bg-green-100 text-green-800">
                                {{ ucfirst($beneficiary->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('coach.beneficiaries.show', $beneficiary) }}" class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold rounded-lg transition">
                                Ouvrir le dossier 360°
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Aucun bénéficiaire ne vous est actuellement assigné.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $beneficiaries->links() }}
        </div>
    </div>
</div>
@endsection