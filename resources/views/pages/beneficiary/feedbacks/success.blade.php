
@extends('layouts.public')

@section('title', 'Commentaire envoyé')

@section('content')

<div class="min-h-[75vh] bg-background px-4 py-16">
    <div class="mx-auto max-w-xl rounded-3xl border border-border bg-white p-8 text-center shadow-sm sm:p-12">

        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-primary-light">
            <svg
                class="h-10 w-10 text-primary-dark"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M5 13l4 4L19 7"
                />
            </svg>
        </div>

        <p class="mt-6 text-xs font-bold uppercase tracking-widest text-primary-dark">
            GEL Sud Bénin
        </p>

        <h1 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
            Merci pour votre contribution !
        </h1>

        <p class="mt-4 text-sm leading-7 text-muted">
            Votre commentaire a bien été transmis à notre équipe.
            Votre retour nous aidera à améliorer la qualité de nos services
            et l'accompagnement proposé aux bénéficiaires.
        </p>

        <div class="mt-6 rounded-xl bg-primary-light/50 p-4 text-left">
            <p class="text-sm font-semibold text-text">
                Que se passe-t-il ensuite ?
            </p>

            <p class="mt-2 text-sm leading-6 text-muted">
                Votre commentaire sera examiné par notre équipe.
                Si vous avez proposé un témoignage public, sa publication
                dépendra de sa validation.
            </p>
        </div>

        <a
            href="{{ route('beneficiary.tracking') }}"
            class="mt-8 inline-flex w-full items-center justify-center rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-dark sm:w-auto"
        >
            Retour à mon espace de suivi
        </a>
    </div>
</div>

@endsection
