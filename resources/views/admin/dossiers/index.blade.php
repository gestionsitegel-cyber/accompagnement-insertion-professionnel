
@extends('layouts.admin')

@section('title', 'Gestion des Dossiers Administratifs')

@section('content')
<div class="space-y-4">

    {{-- En-tête, Recherche & Bouton d'export --}}
    <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">
        <div class="flex flex-col items-start justify-between gap-3 md:flex-row md:items-center">
            <div>
                <h2 class="text-lg font-bold text-text">Suivi des Dossiers Administratifs</h2>
                <p class="text-sm text-muted">Gérez le cycle de vie des dossiers et l'accompagnement des bénéficiaires.</p>
            </div>

            <div class="flex w-full flex-col gap-2 sm:flex-row md:w-auto">
                {{-- Bouton Export XLSX --}}
                {{-- Bouton Export XLSX --}}
                <a
                    href="{{ route('admin.dossiers.export', request()->only(['status', 'search'])) }}"
                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a2 2 0 01.707.293l5.414 5.414a2 2 0 01.293.707V19a2 2 0 01-2 2z"
                        />
                    </svg>

                    Exporter (XLSX)
                </a>

                {{-- Recherche --}}
                <form action="{{ route('admin.dossiers.index') }}" method="GET" class="flex w-full gap-2 md:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, prénom ou email..." class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary md:w-48">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <button type="submit" class="rounded-lg bg-primary-dark px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary">
                        Filtrer
                    </button>
                </form>
            </div>
        </div>

        {{-- Onglets de filtres par statut --}}
        <div class="flex flex-wrap gap-2 border-t border-border pt-3">
            <a href="{{ route('admin.dossiers.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ !request('status') ? 'bg-primary text-white' : 'border border-border bg-background text-text hover:border-primary hover:bg-primary-light hover:text-primary-dark' }}">
                Tous ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'transmitted']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ request('status') === 'transmitted' ? 'bg-primary text-white' : 'border border-yellow-200 bg-yellow-50 text-yellow-800' }}">
                Transmis ({{ $counts['transmitted'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'under_review']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ request('status') === 'under_review' ? 'bg-primary text-white' : 'border border-blue-200 bg-blue-50 text-blue-800' }}">
                En prise en charge / Actif ({{ $counts['under_review'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'additional_information_requested']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ request('status') === 'additional_information_requested' ? 'bg-primary text-white' : 'border border-orange-200 bg-orange-50 text-orange-800' }}">
                Complément demandé ({{ $counts['additional_information_requested'] }})
            </a>
            <a href="{{ route('admin.dossiers.index', ['status' => 'processed']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ request('status') === 'processed' ? 'bg-primary text-white' : 'border border-green-200 bg-green-50 text-green-800' }}">
                Traité / Clôturé ({{ $counts['processed'] }})
            </a>
        </div>
    </div>

    {{-- Formulaire pour les actions en masse --}}
    <form action="{{ route('admin.dossiers.bulk') }}" method="POST">
        @csrf

        {{-- Barre d'actions groupées --}}
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-border bg-background p-4 text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-bold text-text">Action en masse :</span>
                <select name="new_status" required class="rounded-lg border border-border bg-white px-2.5 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="">Changer le statut des dossiers sélectionnés vers...</option>
                    <option value="transmitted">Transmis</option>
                    <option value="under_review">En prise en charge</option>
                    <option value="additional_information_requested">Complément demandé</option>
                    <option value="processed">Traité & Clôturé</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark" onclick="return confirm('Mettre à jour le statut des dossiers sélectionnés ?');">
                Appliquer à la sélection
            </button>
        </div>

        {{-- Tableau des dossiers --}}
        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border text-left text-xs">
                    <thead class="bg-background font-bold uppercase text-muted">
                        <tr>
                            <th class="w-10 px-4 py-3">
                                <input type="checkbox" id="selectAll" class="rounded border-border text-primary focus:ring-primary" onclick="toggleAll(this)">
                            </th>
                            <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                            <th class="whitespace-nowrap px-5 py-3">Parcours / Diagnostic</th>
                            <th class="whitespace-nowrap px-5 py-3">Statut Actuel</th>
                            <th class="whitespace-nowrap px-5 py-3">Transmis le</th>
                            <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-white">
                        @forelse($dossiers as $dossier)
                            @php
                                $beneficiary = $dossier->journey?->beneficiary;
                                $fullName = $beneficiary ? "{$beneficiary->last_name} {$beneficiary->first_name}" : 'Aucun';
                                $questionnaireName = $dossier->journey?->questionnaireVersion?->questionnaire?->name ?? 'Aucun';
                            @endphp
                            <tr class="transition hover:bg-background">
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="selected_dossiers[]" value="{{ $dossier->id }}" class="dossier-checkbox rounded border-border text-primary focus:ring-primary">
                                </td>
                                <td class="px-5 py-3">
                                    <div class="font-bold text-text">{{ $fullName }}</div>
                                    <div class="text-muted">{{ $beneficiary->email ?? 'Aucun' }}</div>
                                </td>
                                <td class="px-5 py-3 font-medium text-text">
                                    {{ $questionnaireName }}
                                </td>
                                <td class="px-5 py-3">
                                    @php
                                        $statusLabels = [
                                            'transmitted' => 'Dossier transmis',
                                            'under_review' => 'En cours d’examen',
                                            'additional_information_requested' => 'Informations complémentaires demandées',
                                            'processed' => 'Dossier traité',
                                        ];

                                        $badgeColors = [
                                            'transmitted' => 'bg-yellow-100 text-yellow-800',
                                            'under_review' => 'bg-blue-100 text-blue-800',
                                            'additional_information_requested' => 'bg-orange-100 text-orange-800',
                                            'processed' => 'bg-primary-light text-primary-dark',
                                        ];

                                        $statusLabel = $statusLabels[$dossier->status] ?? 'Statut inconnu';
                                    @endphp

                                    <span class="inline-flex rounded-full px-2.5 py-1 font-semibold {{ $badgeColors[$dossier->status] ?? 'bg-background text-muted' }}">
                                        {{ $dossier->statusLabel() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-muted">
                                    {{ $dossier->transmitted_at?->format('d/m/Y H:i') ?? $dossier->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <a href="{{ route('admin.dossiers.show', $dossier) }}" class="inline-flex rounded-lg border border-primary/20 bg-primary-light px-3 py-1.5 font-semibold text-primary-dark transition hover:bg-primary hover:text-white">
                                        Gérer le dossier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-muted">
                                    Aucun dossier administratif trouvé pour ce filtre.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-border px-5 py-3">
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
