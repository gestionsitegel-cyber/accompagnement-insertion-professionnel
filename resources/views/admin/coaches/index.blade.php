
@extends('layouts.admin')

@section('title', 'Gestion des Affectations de Coachs')

@section('content')
<div class="space-y-4">

    {{-- En-tête --}}
    <div class="flex flex-col items-start justify-between gap-3 rounded-2xl border border-border bg-white px-5 py-4 shadow-sm md:flex-row md:items-center">
        <div>
            <h2 class="text-lg font-bold text-text">Affectation des Coachs aux Bénéficiaires</h2>
            <p class="text-sm text-muted">Gérez l'attribution des coachs (rôle coach) aux dossiers bénéficiaires.</p>
        </div>
        <div class="rounded-xl border border-primary/20 bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">
            Coachs actifs disponibles : {{ $coaches->count() }}
        </div>
    </div>

    {{-- Tableau des bénéficiaires et de leurs coachs --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-border text-left text-xs">
                <thead class="bg-background font-bold uppercase text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Contact</th>
                        <th class="whitespace-nowrap px-5 py-3">Coach Actuel</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Action / Assigner</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-white">
                    @forelse($beneficiaries as $beneficiary)
                        @php
                            $activeAssignment = $beneficiary->coachAssignments->where('status', \App\Models\CoachAssignment::STATUS_ACTIVE)->first();
                        @endphp
                        <tr class="transition hover:bg-background">
                            <td class="px-5 py-3 font-bold text-text">
                                {{ $beneficiary->name ?? ($beneficiary->first_name . ' ' . $beneficiary->last_name) }}
                            </td>
                            <td class="px-5 py-3 text-muted">
                                {{ $beneficiary->email ?? 'Aucun' }}
                            </td>
                            <td class="px-5 py-3">
                                @if($activeAssignment && $activeAssignment->coach)
                                    <span class="inline-flex rounded-lg border border-border bg-background px-2.5 py-1 font-semibold text-text">
                                        {{ $activeAssignment->coach->name }}
                                    </span>
                                @else
                                    <span class="font-semibold italic text-orange-600">Aucun coach assigné</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <form action="{{ route('admin.coaches.assign', $beneficiary) }}" method="POST" class="inline-flex items-center justify-end gap-2">
                                        @csrf
                                        <select name="coach_id" required class="max-w-48 rounded-lg border border-border bg-white px-2 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                                            <option value="">Choisir un coach...</option>
                                            @foreach($coaches as $coach)
                                                <option value="{{ $coach->id }}" {{ ($activeAssignment && $activeAssignment->coach_id === $coach->id) ? 'selected' : '' }}>
                                                    {{ $coach->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-lg bg-primary px-3 py-2 font-semibold text-white transition hover:bg-primary-dark">
                                            Assigner
                                        </button>
                                    </form>

                                    @if($activeAssignment)
                                        <form action="{{ route('admin.coaches.unassign', $activeAssignment) }}" method="POST" class="inline-block" onsubmit="return confirm('Retirer ce coach du suivi ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[11px] font-semibold text-red-600 underline transition hover:text-red-800">
                                                Retirer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-muted">
                                Aucun bénéficiaire enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border px-5 py-3">
            {{ $beneficiaries->links() }}
        </div>
    </div>

</div>
@endsection
