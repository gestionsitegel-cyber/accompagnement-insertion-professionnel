
@extends('layouts.public')

@section('title', 'Témoignages des bénéficiaires')

@section('content')

<div class="min-h-screen bg-background">
    <section class="relative overflow-hidden bg-primary-dark px-4 py-20 text-white">
        <div class="relative z-10 mx-auto max-w-5xl text-center">
            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-white/80">
                Ils témoignent
            </p>

            <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">
                Leurs expériences, leurs parcours
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/85">
                Découvrez les témoignages de bénéficiaires ayant participé
                aux dispositifs d'orientation, de diagnostic et d'accompagnement
                de GEL Sud Bénin.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        @if($testimonials->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($testimonials as $testimonial)
                    <article class="flex h-full flex-col rounded-2xl border border-border bg-white p-6 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <div class="flex gap-1 text-amber-400"
                                 aria-label="Note : {{ $testimonial->rating ?? 'non renseignée' }} sur 5">
                                @if($testimonial->rating)
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $testimonial->rating ? '' : 'text-gray-200' }}">
                                            ★
                                        </span>
                                    @endfor
                                @else
                                    <span class="text-xs text-muted">
                                        Sans note
                                    </span>
                                @endif
                            </div>

                            <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary-dark">
                                Témoignage
                            </span>
                        </div>

                        <blockquote class="flex-1 text-sm leading-7 text-text">
                            « {{ $testimonial->comment }} »
                        </blockquote>

                        <div class="mt-6 border-t border-border pt-4">
                            <p class="font-bold text-text">
                                {{ $testimonial->display_name ?: 'Bénéficiaire anonyme' }}
                            </p>

                            <p class="mt-1 text-xs text-muted">
                                Publié le {{ $testimonial->published_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $testimonials->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-border bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-primary-light text-primary-dark">
                    <span class="text-2xl">💬</span>
                </div>

                <h2 class="text-xl font-bold text-text">
                    Aucun témoignage disponible pour le moment
                </h2>

                <p class="mx-auto mt-3 max-w-lg text-sm leading-6 text-muted">
                    Les témoignages de nos bénéficiaires seront affichés ici
                    après validation et autorisation de publication.
                </p>
            </div>
        @endif
    </section>
</div>

@endsection
