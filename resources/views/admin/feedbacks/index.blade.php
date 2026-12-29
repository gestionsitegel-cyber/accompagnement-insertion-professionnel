
@extends('layouts.admin')

@section('title', 'Gestion des commentaires et témoignages')

@section('content')

@php
    $statusLabels = [
        'pending' => 'En attente',
        'approved' => 'Approuvé',
        'rejected' => 'Rejeté',
        'archived' => 'Archivé',
    ];

    $statusColors = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'approved' => 'bg-blue-100 text-blue-800',
        'rejected' => 'bg-red-100 text-red-800',
        'archived' => 'bg-gray-100 text-gray-700',
    ];

    $typeLabels = [
        'private_feedback' => 'Commentaire privé',
        'testimonial' => 'Témoignage public',
    ];

    $journeyLabels = [
        'professional_diagnostic' => 'Diagnostic professionnel',
        'primo_entrepreneur' => 'Primo-Entrepreneur',
        'business_360' => 'Diagnostic Entrepreneur 360°',
    ];
@endphp

<div class="space-y-4">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-bold text-text">
                Commentaires et témoignages
            </h2>
            <p class="mt-1 text-sm text-muted">
                Consultez les avis des bénéficiaires et gérez leur modération.
            </p>
        </div>
    </div>

    {{-- STATISTIQUES --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-5">

        <div class="rounded-2xl border border-border bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-muted">Total des avis</p>
            <p class="mt-2 text-2xl font-extrabold text-text">
                {{ $statistics['total'] }}
            </p>
            <p class="mt-1 text-xs text-muted">Toutes contributions</p>
        </div>

        <div class="rounded-2xl border border-yellow-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-yellow-700">En attente</p>
            <p class="mt-2 text-2xl font-extrabold text-yellow-700">
                {{ $statistics['pending'] }}
            </p>
            <p class="mt-1 text-xs text-muted">À examiner</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-blue-700">Approuvés</p>
            <p class="mt-2 text-2xl font-extrabold text-blue-700">
                {{ $statistics['approved'] }}
            </p>
            <p class="mt-1 text-xs text-muted">Avis validés</p>
        </div>

        <div class="rounded-2xl border border-red-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold text-red-700">Rejetés</p>
            <p class="mt-2 text-2xl font-extrabold text-red-700">
                {{ $statistics['rejected'] }}
            </p>
            <p class="mt-1 text-xs text-muted">Avis non retenus</p>
        </div>

        <div class="col-span-2 rounded-2xl border border-primary/20 bg-white p-4 shadow-sm lg:col-span-1">
            <p class="text-xs font-semibold text-primary-dark">Publiés</p>
            <p class="mt-2 text-2xl font-extrabold text-primary-dark">
                {{ $statistics['published'] }}
            </p>
            <p class="mt-1 text-xs text-muted">Visibles publiquement</p>
        </div>

    </div>

    {{-- FILTRES --}}
    <div class="space-y-4 rounded-2xl border border-border bg-white p-5 shadow-sm">

        <div>
            <h3 class="text-sm font-bold text-text">
                Rechercher et filtrer les contributions
            </h3>
            <p class="mt-1 text-xs text-muted">
                Combinez les critères pour retrouver rapidement un commentaire.
            </p>
        </div>

        <form action="{{ route('admin.feedbacks.index') }}" method="GET">

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Recherche --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-text">
                        Recherche
                    </label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nom, référence, téléphone, commentaire..."
                        class="w-full rounded-lg border border-border bg-white px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                </div>

                {{-- Type --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-text">
                        Type de contribution
                    </label>
                    <select
                        name="type"
                        class="w-full rounded-lg border border-border bg-white px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                        <option value="">Tous les types</option>
                        <option value="private_feedback" @selected(request('type') === 'private_feedback')>
                            Commentaire privé
                        </option>
                        <option value="testimonial" @selected(request('type') === 'testimonial')>
                            Témoignage public
                        </option>
                    </select>
                </div>

                {{-- Statut --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-text">
                        Statut de modération
                    </label>
                    <select
                        name="status"
                        class="w-full rounded-lg border border-border bg-white px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                        <option value="">Tous les statuts</option>
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Parcours --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-text">
                        Parcours concerné
                    </label>
                    <select
                        name="journey_id"
                        class="w-full rounded-lg border border-border bg-white px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                        <option value="">Tous les parcours</option>
                        @foreach($journeys as $journey)
                            <option
                                value="{{ $journey->id }}"
                                @selected((string) request('journey_id') === (string) $journey->id)
                            >
                                {{ $journeyLabels[$journey->journey_type] ?? 'Autre parcours' }}
                                — {{ $journey->beneficiary?->reference ?? 'Sans bénéficiaire' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Date début --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-text">
                        Date de début
                    </label>
                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full rounded-lg border border-border bg-white px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                </div>

                {{-- Date fin --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-text">
                        Date de fin
                    </label>
                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="w-full rounded-lg border border-border bg-white px-3 py-2.5 text-xs text-text outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                </div>

            </div>

            <div class="mt-4 flex flex-col gap-2 border-t border-border pt-4 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('admin.feedbacks.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-border bg-white px-4 py-2.5 text-xs font-semibold text-text transition hover:bg-background"
                >
                    Réinitialiser
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Appliquer les filtres
                </button>

            </div>
        </form>
    </div>

    {{-- LISTE DES COMMENTAIRES --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-border p-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-sm font-bold text-text">
                    Liste des contributions
                </h3>
                <p class="mt-1 text-xs text-muted">
                    {{ $feedbacks->total() }} résultat(s) trouvé(s)
                </p>
            </div>

            <span class="rounded-lg bg-background px-3 py-2 text-xs font-semibold text-muted">
                {{ $feedbacks->count() }} sur cette page
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-border text-left text-xs">

                <thead class="bg-background font-bold uppercase text-muted">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Bénéficiaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Type</th>
                        <th class="whitespace-nowrap px-5 py-3">Commentaire</th>
                        <th class="whitespace-nowrap px-5 py-3">Note</th>
                        <th class="whitespace-nowrap px-5 py-3">Modération</th>
                        <th class="whitespace-nowrap px-5 py-3">Publication</th>
                        <th class="whitespace-nowrap px-5 py-3">Date</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border bg-white">

                    @forelse($feedbacks as $feedback)

                        @php
                            $beneficiary = $feedback->beneficiary;
                            $status = $feedback->status;
                            $isPublished = !is_null($feedback->published_at);
                        @endphp

                        <tr class="transition hover:bg-background/70">

                            {{-- Bénéficiaire --}}
                            <td class="min-w-48 px-5 py-4">
                                <div class="font-bold text-text">
                                    {{ $beneficiary
                                        ? $beneficiary->first_name . ' ' . $beneficiary->last_name
                                        : 'Bénéficiaire indisponible' }}
                                </div>

                                <div class="mt-1 text-muted">
                                    {{ $beneficiary?->reference ?? 'Sans référence' }}
                                </div>

                                @if($feedback->type === 'testimonial' && $feedback->display_name)
                                    <div class="mt-2 rounded-md bg-primary-light px-2 py-1 text-[10px] text-primary-dark">
                                        Nom public : {{ $feedback->display_name }}
                                    </div>
                                @endif
                            </td>

                            {{-- Type --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if($feedback->type === 'testimonial')
                                    <span class="inline-flex rounded-full bg-primary-light px-2.5 py-1 font-semibold text-primary-dark">
                                        Témoignage
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 font-semibold text-gray-700">
                                        Privé
                                    </span>
                                @endif
                            </td>

                            {{-- Commentaire --}}
                            <td class="max-w-xs px-5 py-4">
                                <p class="line-clamp-2 leading-5 text-text">
                                    {{ $feedback->comment }}
                                </p>
                            </td>

                            {{-- Note --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if($feedback->rating)
                                    <span class="font-bold text-text">
                                        {{ $feedback->rating }}/5
                                    </span>
                                    <span class="text-yellow-500">★</span>
                                @else
                                    <span class="text-muted">Non noté</span>
                                @endif
                            </td>

                            {{-- Statut --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$status] ?? $status }}
                                </span>
                            </td>

                            {{-- Publication --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if($feedback->isPublished())
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 font-semibold text-green-800">
                                        Publié
                                    </span>

                                @elseif($feedback->type === 'private_feedback')
                                    <span class="text-muted">
                                        Non publiable
                                    </span>

                                @elseif($feedback->publication_consent)
                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 font-semibold text-blue-700">
                                        Accord donné
                                    </span>

                                    <div class="mt-1 text-[10px] text-muted">
                                        Non publié
                                    </div>

                                @else
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 font-semibold text-red-700">
                                        Sans consentement
                                    </span>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td class="whitespace-nowrap px-5 py-4 text-muted">
                                {{ $feedback->created_at?->format('d/m/Y') }}
                                <div class="mt-1 text-[10px]">
                                    {{ $feedback->created_at?->format('H:i') }}
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.feedbacks.show', $feedback) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-primary/20 bg-primary-light px-3 py-2 font-semibold text-primary-dark transition hover:bg-primary hover:text-white"
                                >
                                    Examiner
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-background">
                                    <svg class="h-6 w-6 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5m-9 5h16a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <p class="mt-3 font-semibold text-text">
                                    Aucun commentaire trouvé
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Aucune contribution ne correspond aux critères sélectionnés.
                                </p>

                                @if(request()->hasAny(['search', 'type', 'status', 'journey_id', 'date_from', 'date_to']))
                                    <a
                                        href="{{ route('admin.feedbacks.index') }}"
                                        class="mt-4 inline-flex text-xs font-semibold text-primary-dark hover:underline"
                                    >
                                        Effacer les filtres
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($feedbacks->hasPages())
            <div class="border-t border-border px-5 py-4">
                {{ $feedbacks->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
