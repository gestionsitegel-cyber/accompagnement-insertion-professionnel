
@extends('layouts.admin')

@section('title', 'Détail de la contribution')

@section('content')

@php
    $beneficiary = $feedback->beneficiary;
    $journey = $feedback->journey;

    $statusLabels = [
        'pending' => 'En attente de modération',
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

    $journeyLabels = [
        'professional_diagnostic' => 'Diagnostic professionnel',
        'primo_entrepreneur' => 'Primo-Entrepreneur',
        'business_360' => 'Diagnostic Entrepreneur 360°',
    ];

    $isPrivate = $feedback->type === 'private_feedback';
    $isPublished = $feedback->isPublished();
    $isApproved = $feedback->status === 'approved';
    $isArchived = $feedback->status === 'archived';
    $hasConsent = (bool) $feedback->publication_consent;
    $canPublish = $feedback->canBePublished();
@endphp

<div class="space-y-4">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-lg font-bold text-text">
                    Détail de la contribution
                </h2>

                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $statusColors[$feedback->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $statusLabels[$feedback->status] ?? $feedback->status }}
                </span>
            </div>

            <p class="mt-1 text-sm text-muted">
                Consultation et modération d'un commentaire bénéficiaire.
            </p>
        </div>

        <a
            href="{{ route('admin.feedbacks.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-border bg-white px-4 py-2.5 text-xs font-semibold text-text transition hover:bg-background"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour à la liste
        </a>

    </div>

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-bold">Une erreur est survenue :</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ALERTE PUBLICATION --}}
    @if($isPublished)
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <div>
                <p class="text-sm font-bold text-green-800">
                    Ce témoignage est actuellement publié.
                </p>
                <p class="mt-1 text-xs text-green-700">
                    Publication effectuée le {{ $feedback->published_at->format('d/m/Y à H:i') }}.
                </p>
            </div>
        </div>
    @elseif($isPrivate)
        <div class="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
            <span class="text-lg">🔒</span>
            <div>
                <p class="text-sm font-bold text-gray-800">
                    Commentaire confidentiel
                </p>
                <p class="mt-1 text-xs text-gray-600">
                    Ce commentaire est exclusivement réservé à l'équipe habilitée. Il ne peut pas être publié sur le site.
                </p>
            </div>
        </div>
    @elseif(!$hasConsent)
        <div class="flex items-start gap-3 rounded-xl border border-orange-200 bg-orange-50 p-4">
            <span class="text-lg">⚠️</span>
            <div>
                <p class="text-sm font-bold text-orange-800">
                    Consentement de publication absent
                </p>
                <p class="mt-1 text-xs text-orange-700">
                    Ce témoignage ne peut pas être publié sans autorisation explicite du bénéficiaire.
                </p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        {{-- COLONNE PRINCIPALE --}}
        <div class="space-y-4 lg:col-span-2">

            {{-- INFORMATIONS DU BÉNÉFICIAIRE --}}
            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

                <div class="mb-4 border-b border-border pb-3">
                    <h3 class="text-sm font-bold text-text">
                        Informations du bénéficiaire
                    </h3>
                </div>

                @if($beneficiary)

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-xs text-muted">Nom complet</p>
                            <p class="mt-1 text-sm font-bold text-text">
                                {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Référence du dossier</p>
                            <p class="mt-1 text-sm font-bold text-primary-dark">
                                {{ $beneficiary->reference }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Téléphone</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                {{ $beneficiary->phone ?: 'Non renseigné' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Adresse e-mail</p>
                            <p class="mt-1 break-all text-sm font-semibold text-text">
                                {{ $beneficiary->email ?: 'Non renseignée' }}
                            </p>
                        </div>

                    </div>

                @else
                    <p class="text-sm text-muted">
                        Les informations du bénéficiaire ne sont plus disponibles.
                    </p>
                @endif

            </div>

            {{-- PARCOURS ASSOCIÉ --}}
            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

                <div class="mb-4 border-b border-border pb-3">
                    <h3 class="text-sm font-bold text-text">
                        Parcours et dossier administratif
                    </h3>
                </div>

                @if($journey)

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-xs text-muted">Type de parcours</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                {{ $journeyLabels[$journey->journey_type] ?? 'Parcours d’accompagnement' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Identifiant du parcours</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                #{{ $journey->id }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">État du parcours</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                {{ ucfirst(str_replace('_', ' ', $journey->status ?? 'Non renseigné')) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-muted">Étapes du parcours</p>
                            <p class="mt-1 text-sm font-semibold text-text">
                                {{ $journey->steps->count() }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-4 border-t border-border pt-4">
                        <p class="text-xs text-muted">
                            Dossier administratif associé
                        </p>

                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $journey->administrativeDossier ? 'Un dossier administratif est associé.' : 'Aucun dossier administratif associé.' }}
                        </p>
                    </div>

                @else

                    <p class="text-sm text-muted">
                        Cette contribution n'est pas associée à un parcours particulier.
                    </p>

                @endif

            </div>

            {{-- COMMENTAIRE --}}
            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

                <div class="mb-4 flex items-center justify-between gap-2 border-b border-border pb-3">
                    <h3 class="text-sm font-bold text-text">
                        Contenu de la contribution
                    </h3>

                    @if($isPrivate)
                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-bold text-gray-700">
                            Privé
                        </span>
                    @else
                        <span class="rounded-full bg-primary-light px-2.5 py-1 text-[10px] font-bold text-primary-dark">
                            Témoignage public
                        </span>
                    @endif
                </div>

                {{-- Note --}}
                <div class="mb-5">
                    <p class="text-xs font-semibold text-muted">
                        Évaluation de l'expérience
                    </p>

                    @if($feedback->rating)
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-2xl font-extrabold text-text">
                                {{ $feedback->rating }}/5
                            </span>

                            <span class="text-xl tracking-widest text-yellow-500">
                                {{ str_repeat('★', $feedback->rating) }}{{ str_repeat('☆', 5 - $feedback->rating) }}
                            </span>
                        </div>
                    @else
                        <p class="mt-2 text-sm text-muted">
                            Aucune note attribuée.
                        </p>
                    @endif
                </div>

                {{-- Texte --}}
                <div>
                    <p class="text-xs font-semibold text-muted">
                        Commentaire du bénéficiaire
                    </p>

                    <div class="mt-3 whitespace-pre-line rounded-xl border border-border bg-background p-5 text-sm leading-7 text-text">{{ $feedback->comment }}</div>
                </div>

                @if(!$isPrivate)
                    <div class="mt-5 border-t border-border pt-4">
                        <p class="text-xs font-semibold text-muted">
                            Identité destinée à l'affichage public
                        </p>

                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $feedback->display_name ?: 'Anonyme' }}
                        </p>

                        <p class="mt-1 text-[11px] text-muted">
                            Ce nom est distinct de l'identité administrative du bénéficiaire.
                        </p>
                    </div>
                @endif

            </div>

        </div>

        {{-- COLONNE LATÉRALE --}}
        <div class="space-y-4">

            {{-- INFORMATIONS DE MODÉRATION --}}
            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="mb-4 border-b border-border pb-3 text-sm font-bold text-text">
                    Modération
                </h3>

                <div class="space-y-4">

                    <div>
                        <p class="text-xs text-muted">Type de contribution</p>
                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $isPrivate ? 'Commentaire privé' : 'Témoignage public' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Statut actuel</p>
                        <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusColors[$feedback->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusLabels[$feedback->status] ?? $feedback->status }}
                        </span>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Soumis le</p>
                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $feedback->created_at?->format('d/m/Y à H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Modéré par</p>
                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $feedback->reviewer?->name ?? 'Pas encore modéré' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">Date de modération</p>
                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $feedback->reviewed_at?->format('d/m/Y à H:i') ?? 'Non modéré' }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- CONSENTEMENT --}}
            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="mb-4 border-b border-border pb-3 text-sm font-bold text-text">
                    Autorisation de publication
                </h3>

                @if($isPrivate)

                    <div class="rounded-xl bg-gray-50 p-4">
                        <p class="text-sm font-semibold text-gray-800">
                            Sans objet
                        </p>
                        <p class="mt-1 text-xs leading-5 text-gray-600">
                            Ce commentaire est privé et ne peut pas être publié.
                        </p>
                    </div>

                @elseif($hasConsent)

                    <div class="rounded-xl bg-green-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="text-green-700">✓</span>
                            <p class="text-sm font-bold text-green-800">
                                Consentement accordé
                            </p>
                        </div>
                        <p class="mt-2 text-xs leading-5 text-green-700">
                            Le bénéficiaire a explicitement autorisé la publication de son témoignage.
                        </p>

                        @if($feedback->publication_consent_at)
                            <p class="mt-2 text-xs text-green-700">
                                Accord enregistré le
                                {{ $feedback->publication_consent_at->format('d/m/Y à H:i') }}.
                            </p>
                        @endif
                    </div>

                @else

                    <div class="rounded-xl bg-orange-50 p-4">
                        <p class="text-sm font-bold text-orange-800">
                            Consentement absent
                        </p>
                        <p class="mt-2 text-xs leading-5 text-orange-700">
                            Aucune publication n'est autorisée.
                        </p>
                    </div>

                @endif

                @if(!$isPrivate && $feedback->display_name)
                    <div class="mt-4">
                        <p class="text-xs text-muted">
                            Nom autorisé pour l'affichage
                        </p>
                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $feedback->display_name }}
                        </p>
                    </div>
                @endif

            </div>

            {{-- ACTIONS DE MODÉRATION --}}
            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm">

                <h3 class="mb-4 border-b border-border pb-3 text-sm font-bold text-text">
                    Actions administratives
                </h3>

                <div class="space-y-3">

                    {{-- Approuver --}}
                    @if(!$isApproved && !$isArchived)
                        <form
                            action="{{ route('admin.feedbacks.approve', $feedback) }}"
                            method="POST"
                            onsubmit="return confirm('Confirmer l’approbation de cette contribution ?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-primary px-4 py-2.5 text-xs font-bold text-white transition hover:bg-primary-dark"
                            >
                                Approuver la contribution
                            </button>
                        </form>
                    @endif

                    {{-- Rejeter --}}
                    @if(!$isArchived && $feedback->status !== 'rejected')
                        <form
                            action="{{ route('admin.feedbacks.reject', $feedback) }}"
                            method="POST"
                            onsubmit="return confirm('Confirmer le rejet de cette contribution ?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="w-full rounded-lg border border-red-200 bg-white px-4 py-2.5 text-xs font-bold text-red-700 transition hover:bg-red-50"
                            >
                                Rejeter
                            </button>
                        </form>
                    @endif

                    {{-- Publier --}}
                    @if($canPublish && !$isPublished)
                        <form
                            action="{{ route('admin.feedbacks.publish', $feedback) }}"
                            method="POST"
                            onsubmit="return confirm('Publier ce témoignage sur le site public ?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-green-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-green-700"
                            >
                                Publier sur le site
                            </button>
                        </form>
                    @endif

                    {{-- Dépublier --}}
                    @if($isPublished)
                        <form
                            action="{{ route('admin.feedbacks.unpublish', $feedback) }}"
                            method="POST"
                            onsubmit="return confirm('Retirer ce témoignage de l’affichage public ?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="w-full rounded-lg border border-orange-200 bg-orange-50 px-4 py-2.5 text-xs font-bold text-orange-800 transition hover:bg-orange-100"
                            >
                                Retirer de la publication
                            </button>
                        </form>
                    @endif

                    {{-- Archiver --}}
                    @if(!$isArchived)
                        <form
                            action="{{ route('admin.feedbacks.archive', $feedback) }}"
                            method="POST"
                            onsubmit="return confirm('Archiver définitivement cette contribution ?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="w-full rounded-lg border border-border bg-white px-4 py-2.5 text-xs font-semibold text-muted transition hover:bg-background"
                            >
                                Archiver
                            </button>
                        </form>
                    @endif

                    @if($isArchived)
                        <div class="rounded-lg bg-gray-50 p-3 text-center text-xs text-muted">
                            Cette contribution est archivée. Les actions de modération sont désactivées.
                        </div>
                    @endif

                </div>

                <p class="mt-4 border-t border-border pt-3 text-[11px] leading-5 text-muted">
                    L'approbation et la publication sont deux opérations distinctes. Un témoignage doit être approuvé et disposer d'un consentement valide avant sa publication.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
