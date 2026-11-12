@extends('layouts.admin')

@section('title', 'Gestion des Affectations de Coachs')

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Affectation des Coachs aux Bénéficiaires</h2>
            <p class="text-sm text-gray-600">Gérez l'attribution des coachs (rôle coach) aux dossiers bénéficiaires.</p>
        </div>
        <div class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-xl text-xs font-semibold">
            Coachs actifs disponibles : {{ $coaches->count() }}
        </div>
    </div>

    {{-- Tableau des bénéficiaires et de leurs coachs --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                <tr>
                    <th class="px-6 py-3">Bénéficiaire</th>
                    <th class="px-6 py-3">Contact</th>
                    <th class="px-6 py-3">Coach Actuel</th>
                    <th class="px-6 py-3 text-right">Action / Assigner</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($beneficiaries as $beneficiary)
                    @php
                        $activeAssignment = $beneficiary->coachAssignments->where('status', \App\Models\CoachAssignment::STATUS_ACTIVE)->first();
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $beneficiary->name ?? ($beneficiary->first_name . ' ' . $beneficiary->last_name) }}
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $beneficiary->email ?? 'Aucun' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($activeAssignment && $activeAssignment->coach)
                                <span class="font-semibold text-gray-900 bg-gray-100 px-2.5 py-1 rounded-lg">
                                    {{ $activeAssignment->coach->name }}
                                </span>
                            @else
                                <span class="text-orange-600 font-semibold italic">Aucun coach assigné</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.coaches.assign', $beneficiary) }}" method="POST" class="inline-flex items-center gap-2 justify-end">
                                @csrf
                                <select name="coach_id" required class="rounded-lg border border-gray-300 px-2 py-1 text-xs bg-white">
                                    <option value="">Choisir un coach...</option>
                                    @foreach($coaches as $coach)
                                        <option value="{{ $coach->id }}" {{ ($activeAssignment && $activeAssignment->coach_id === $coach->id) ? 'selected' : '' }}>
                                            {{ $coach->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">
                                    Assigner
                                </button>
                            </form>

                            @if($activeAssignment)
                                <form action="{{ route('admin.coaches.unassign', $activeAssignment) }}" method="POST" class="inline-block ml-1" onsubmit="return confirm('Retirer ce coach du suivi ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-[11px] font-semibold underline">
                                        Retirer
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Aucun bénéficiaire enregistré pour le moment.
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