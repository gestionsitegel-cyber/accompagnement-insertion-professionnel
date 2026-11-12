@extends('layouts.admin')

@section('title', 'Gestion des Dossiers Administratifs')

@section('content')
<div class="space-y-6">

    {{-- En-tête, Recherche & Bouton d'export --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Suivi des Dossiers Administratifs</h2>
                <p class="text-sm text-gray-600">Gérez le cycle de vie des dossiers et l'accompagnement des bénéficiaires.</p>
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto">
                {{-- Bouton Export CSV --}}
                <a href="{{ route('admin.dossiers.export', request()->all()) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Exporter (CSV)
                </a>

                {{-- Recherche --}}
                <form action="{{ route('admin.dossiers.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, prénom ou email..." class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white w-full md:w-48">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-semibold rounded-lg">Filtrer</button>
                </form>
            </div>
        </div>

        {{-- Onglets de filtres par statut --}}
        <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-100">
            <a href="{{ route('admin.dossiers.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Tous ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'transmitted']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'transmitted' ? 'bg-indigo-600 text-white' : 'bg-yellow-50 text-yellow-800 border border-yellow-200' }}">
                Transmis ({{ $counts['transmitted'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'under_review']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'under_review' ? 'bg-indigo-600 text-white' : 'bg-blue-50 text-blue-800 border border-blue-200' }}">
                En prise en charge / Actif ({{ $counts['under_review'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'additional_information_requested']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'additional_information_requested' ? 'bg-indigo-600 text-white' : 'bg-orange-50 text-orange-800 border border-orange-200' }}">
                Complément demandé ({{ $counts['additional_information_requested'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'processed']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') === 'processed' ? 'bg-indigo-600 text-white' : 'bg-green-50 text-green-800 border border-green-200' }}">
                Traité / Clôturé ({{ $counts['processed'] }})
            </a>
        </div>
    </div>

    {{-- Formulaire pour les actions en masse --}}
    <form action="{{ route('admin.dossiers.bulk') }}" method="POST">
        @csrf

        {{-- Barre d'actions groupées --}}
        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200 mb-4 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-700">Action en masse :</span>
                <select name="new_status" required class="rounded-lg border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Changer le statut des dossiers sélectionnés vers...</option>
                    <option value="transmitted">Transmis</option>
                    <option value="under_review">En prise en charge</option>
                    <option value="additional_information_requested">Complément demandé</option>
                    <option value="processed">Traité & Clôturé</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-sm transition" onclick="return confirm('Mettre à jour le statut des dossiers sélectionnés ?');">
                Appliquer à la sélection
            </button>
        </div>

        {{-- Tableau des dossiers --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" onclick="toggleAll(this)">
                        </th>
                        <th class="px-6 py-3">Bénéficiaire</th>
                        <th class="px-6 py-3">Parcours / Diagnostic</th>
                        <th class="px-6 py-3">Statut Actuel</th>
                        <th class="px-6 py-3">Transmis le</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($dossiers as $dossier)
                        @php
                            $beneficiary = $dossier->journey?->beneficiary;
                            $fullName = $beneficiary ? "{$beneficiary->last_name} {$beneficiary->first_name}" : 'Aucun';
                            $questionnaireName = $dossier->journey?->questionnaireVersion?->questionnaire?->name ?? 'Aucun';
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-4">
                                <input type="checkbox" name="selected_dossiers[]" value="{{ $dossier->id }}" class="dossier-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $fullName }}</div>
                                <div class="text-gray-500">{{ $beneficiary->email ?? 'Aucun' }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $questionnaireName }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeColors = [
                                        'transmitted' => 'bg-yellow-100 text-yellow-800',
                                        'under_review' => 'bg-blue-100 text-blue-800',
                                        'additional_information_requested' => 'bg-orange-100 text-orange-800',
                                        'processed' => 'bg-green-100 text-green-800',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 font-semibold {{ $badgeColors[$dossier->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $dossier->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $dossier->transmitted_at?->format('d/m/Y H:i') ?? $dossier->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.dossiers.show', $dossier) }}" class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold rounded-lg transition">
                                    Gérer le dossier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Aucun dossier administratif trouvé pour ce filtre.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-6 py-4 border-t border-gray-200">
                {{ $dossiers->links() }}
            </div>
        </div>
    </form>

</div>

<script>
    function toggleAll(source) {
        checkboxes = document.getElementsByClassName('dossier-checkbox');
        for(var i=0, n=checkboxes.length;i<n;i++) {
            checkboxes[i].checked = source.checked;
        }
    }
</script>
@endsection