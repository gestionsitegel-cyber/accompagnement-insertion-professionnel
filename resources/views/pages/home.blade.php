
@extends('layouts.public')

@section('title', 'Accueil | Mon parcours professionnel')

@section('content')

<section class="relative isolate overflow-hidden bg-primary-light">

    {{-- Image des professionnels à droite --}}
    <div class="absolute inset-y-0 right-0 -z-10 w-full lg:w-[58%]">
        <img
            src="/images/hero_professionels.png"
            alt=""
            class="h-full w-full object-cover object-center"
        >

        {{-- Fondu pour préserver la lisibilité du texte --}}
        <div class="absolute inset-0 bg-gradient-to-r from-primary-light via-white/60 to-white/10"></div>
    </div>

    {{-- Contenu --}}
    <div class="mx-auto max-w-[1180px] px-5 py-20 sm:py-24 lg:py-28">
        <div class="max-w-3xl">

            <h1
                class="mt-2 text-4xl font-extrabold tracking-tight
                       text-text sm:text-5xl lg:text-6xl"
            >
                Construisez votre parcours professionnel
                avec un accompagnement adapté.
            </h1>

            <p class="mt-6 max-w-2xl text-lg leading-8 text-muted">
                Explorez les possibilités qui correspondent à votre
                situation, identifiez vos besoins et découvrez
                les prochaines étapes de votre parcours.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <x-ui.button href="#diagnostics" size="lg">
                    Commencer mon parcours
                </x-ui.button>

                <x-ui.button
                    href="{{ route('accompagnements') }}"
                    variant="outline"
                    size="lg"
                >
                    Découvrir les accompagnements
                </x-ui.button>
            </div>

        </div>
    </div>
</section>


{{-- Section : À qui s'adresse la plateforme ? --}}
<section id="publics" class="bg-white">

    {{-- 1. Titre et sous-titre avant le visuel --}}
    <div class="mx-auto max-w-[1180px] px-5 pb-10 pt-16 sm:pb-12 sm:pt-20 lg:pt-24">

        <div class="max-w-3xl">
            <p
                class="text-sm font-semibold uppercase
                       tracking-wider text-primary"
            >
                Un accompagnement adapté à votre situation
            </p>

            <h2
                class="mt-4 text-3xl font-extrabold
                       tracking-tight text-text
                       sm:text-4xl lg:text-5xl"
            >
                Chaque parcours commence par votre situation.
            </h2>

            <p
                class="mt-6 text-base leading-8 text-muted sm:text-lg"
            >
                Que vous cherchiez un emploi, prépariez un projet
                ou dirigiez déjà une entreprise, identifiez les
                possibilités qui correspondent à vos besoins.
            </p>
        </div>

    </div>

    {{-- 2. Grand visuel sans texte superposé --}}
    <div
        class="h-[45vh] min-h-[300px] max-h-[900px]
               w-full overflow-hidden sm:h-[60vh]
               lg:h-[75vh]"
    >
        <img
            src="/images/a_qui_sadresse_la_plateforme.png"
            alt="Des professionnels collaborent dans un espace de travail"
            class="h-full w-full object-cover object-center"
            loading="lazy"
        >
    </div>

    {{-- 3. Présentation des trois publics sous l'image --}}
    <div class="mx-auto max-w-[1180px] px-5 py-14 sm:py-12 lg:py-20">

        <div class="grid gap-8 md:grid-cols-3">

            {{-- Public 1 --}}
            <article class="flex items-start gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center
                           justify-center rounded-lg
                           bg-primary-light text-primary-dark"
                    aria-hidden="true"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-text">
                        Vous recherchez un emploi ou une formation
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-muted">
                        Faire le point sur vos compétences et vos objectifs.
                    </p>
                </div>
            </article>

            {{-- Public 2 --}}
            <article class="flex items-start gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center
                           justify-center rounded-lg
                           bg-primary-light text-primary-dark"
                    aria-hidden="true"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 3v2m0 14v2m9-9h-2M5 12H3m12.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42M17.94 17.94l-1.42-1.42M7.06 7.06 5.64 5.64M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-text">
                        Vous préparez un projet entrepreneurial
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-muted">
                        Évaluer votre idée et les besoins de préparation.
                    </p>
                </div>
            </article>

            {{-- Public 3 --}}
            <article class="flex items-start gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center
                           justify-center rounded-lg
                           bg-primary-light text-primary-dark"
                    aria-hidden="true"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 3v18h18M7 14l4-4 4 4 6-7" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-text">
                        Vous dirigez déjà une entreprise
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-muted">
                        Analyser votre activité et vos perspectives
                        de développement.
                    </p>
                </div>
            </article>

        </div>
    </div>

</section>

{{-- Comment ça marche ? --}}
<section id="comment-ca-marche" class="overflow-hidden bg-background py-12 sm:py-20">
    <div class="mx-auto max-w-[1180px] px-5">

        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-bold uppercase tracking-wider text-primary">
                Votre parcours en quelques étapes
            </p>

            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-text sm:text-4xl">
                Comment ça marche ?
            </h2>

            <p class="mt-4 text-base leading-7 text-muted sm:text-lg">
                Avancez étape par étape pour mieux comprendre votre situation,
                identifier vos besoins et découvrir les possibilités
                d'accompagnement adaptées à votre profil.
            </p>
        </div>

        <div class="mt-12 grid items-center gap-10 lg:grid-cols-2 lg:gap-14">

            {{-- Image d'illustration --}}
            <div class="relative">
                <div class="absolute -left-4 -top-4 h-28 w-28 rounded-2xl bg-primary-light sm:-left-6 sm:-top-6">
                </div>

                <img
                    src="/images/comment_ca_marche.png"
                    alt="Des professionnels collaborent autour d'un projet dans un espace de travail"
                    class="relative z-10 h-[320px] w-full rounded-2xl object-cover shadow-md sm:h-[420px]"
                    loading="lazy"
                    decoding="async"
                >

                <div class="absolute -bottom-5 left-4 z-20 max-w-[280px] rounded-xl border border-border bg-white p-4 shadow-md sm:left-6 sm:p-5">
                    <p class="text-sm font-bold text-primary">
                        Mon parcours professionnel
                    </p>

                    <p class="mt-1 text-sm leading-6 text-muted">
                        Mieux se connaître pour mieux préparer son avenir.
                    </p>
                </div>

                <div class="absolute -bottom-3 -right-3 z-0 h-24 w-24 rounded-2xl bg-primary-light">
                </div>
            </div>

            {{-- Les quatre étapes --}}
            <div class="mt-5 space-y-7 lg:mt-0">

                {{-- Étape 1 --}}
                <article class="flex gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-base font-extrabold text-primary-dark">
                        01
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-text">
                            Présentez votre situation
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Renseignez vos informations de départ, votre
                            situation actuelle et vos besoins ou objectifs.
                        </p>
                    </div>
                </article>

                {{-- Étape 2 --}}
                <article class="flex gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-base font-extrabold text-primary-dark">
                        02
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-text">
                            Trouvez votre orientation
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Répondez à quelques questions pour déterminer
                            le parcours de diagnostic correspondant
                            à votre situation.
                        </p>
                    </div>
                </article>

                {{-- Étape 3 --}}
                <article class="flex gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-base font-extrabold text-primary-dark">
                        03
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-text">
                            Réalisez votre diagnostic
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Faites le point sur votre profil, vos
                            compétences, vos besoins et vos priorités
                            grâce aux questions adaptées à votre parcours.
                        </p>
                    </div>
                </article>

                {{-- Étape 4 --}}
                <article class="flex gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-base font-extrabold text-primary-dark">
                        04
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-text">
                            Découvrez les prochaines étapes
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Consultez vos résultats et les recommandations
                            qui pourront guider votre évolution
                            professionnelle ou entrepreneuriale.
                        </p>
                    </div>
                </article>

                <div class="pt-2">
                    <x-ui.button href="#diagnostics" size="lg">
                        Découvrir les diagnostics
                    </x-ui.button>
                </div>

            </div>
        </div>
    </div>
</section>




<section id="diagnostics" class="bg-white py-12 sm:py-20">
    <div class="mx-auto max-w-[1180px] px-5">

        <div class="max-w-2xl">
            <p class="font-semibold text-primary">
                Trouvez votre orientation
            </p>

            <h2 class="mt-2 text-3xl font-bold tracking-tight text-text">
                Un parcours adapté à votre situation
            </h2>

            <p class="mt-4 text-muted">
                Découvrez les parcours correspondant à votre situation
                professionnelle ou entrepreneuriale.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            <x-home.diagnostic-card
                number="01"
                title="Diagnostic professionnel"
                description="Faites le point sur votre situation, vos compétences, vos objectifs et vos besoins en formation ou en insertion professionnelle."
                href="#diagnostic-professionnel"
                label="Découvrir le parcours"
            />

            <x-home.diagnostic-card
                number="02"
                title="Diagnostic Primo-entrepreneur"
                description="Évaluez votre idée de projet, identifiez vos besoins et préparez les prochaines étapes de votre démarche entrepreneuriale."
                href="#diagnostic-primo-entrepreneur"
                label="Découvrir le parcours"
            />

            <x-home.diagnostic-card
                number="03"
                title="Diagnostic Entrepreneur 360°"
                description="Analysez votre activité, identifiez vos priorités et explorez les pistes de développement adaptées à votre entreprise."
                href="#diagnostic-entrepreneur-360"
                label="Découvrir le parcours"
            />

        </div>
    </div>
</section>


{{-- Section : Témoignages --}}
<section id="temoignages" class="bg-white py-12 sm:py-20">
    <div class="mx-auto max-w-[1180px] px-5">

        {{-- En-tête --}}
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-semibold uppercase tracking-wider text-primary">
                Témoignages
            </span>

            <h2 class="mt-3 text-3xl font-bold tracking-tight text-text sm:text-4xl">
                Ils partagent leur expérience
            </h2>

            <p class="mt-4 text-base leading-7 text-muted">
                Découvrez les expériences des bénéficiaires accompagnés
                dans leur parcours professionnel et entrepreneurial.
            </p>
        </div>

        {{-- Liste dynamique des témoignages --}}
        @php
            /*
             * Données de démonstration pour la maquette.
             * À remplacer par les témoignages publiés depuis la base de données.
             */
            $testimonials = collect();
        @endphp

        @if ($testimonials->isNotEmpty())
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($testimonials as $testimonial)

                    {{-- Carte témoignage --}}
                    <article class="flex h-full flex-col rounded-2xl border border-border bg-white p-6 transition hover:shadow-md">

                        {{-- Contenu du témoignage --}}
                        <svg
                            class="h-8 w-8 text-primary"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true"
                        >
                            <path d="M7 11h4V5H5v8c0 3.3 1.7 5 5 5v-2c-2 0-3-1-3-3v-2zm10 0h4V5h-6v8c0 3.3 1.7 5 5 5v-2c-2 0-3-1-3-3v-2z"/>
                        </svg>

                        <blockquote class="mt-4 flex-1 text-sm leading-7 text-text">
                            {{ $testimonial->content }}
                        </blockquote>

                        {{-- Profil du bénéficiaire --}}
                        <div class="mt-6 flex items-center gap-3 border-t border-border pt-5">

                            <img
                                src="{{ $testimonial->profile_image
                                    ? \Illuminate\Support\Facades\Storage::url($testimonial->profile_image)
                                    : asset('images/default-avatar.png') }}"
                                alt="Photo de {{ $testimonial->author_name }}"
                                class="h-12 w-12 shrink-0 rounded-full object-cover"
                                loading="lazy"
                            >

                            <div class="min-w-0">
                                <p class="truncate font-semibold text-text">
                                    {{ $testimonial->author_name }}
                                </p>

                                @if ($testimonial->diagnostic)
                                    <p class="mt-1 text-sm text-muted">
                                        {{ $testimonial->diagnostic->name }}
                                    </p>
                                @endif
                            </div>

                        </div>
                    </article>

                @endforeach
            </div>

        @else
            {{-- État vide : aucun témoignage publié --}}
            <div class="mt-10 rounded-2xl border border-dashed border-border bg-background px-6 py-10 text-center">
                <p class="text-sm text-muted">
                    Les témoignages des bénéficiaires seront bientôt disponibles.
                </p>
            </div>
        @endif

    </div>
</section>


{{-- Section : Questions fréquentes --}}
<section id="faq" class="relative overflow-hidden bg-white py-12 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-5">

        <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">

            {{-- Colonne gauche : présentation --}}
            <div class="lg:sticky lg:top-28 lg:self-start">
                <span class="inline-flex items-center gap-2 rounded-full bg-primary-light px-4 py-2 text-sm font-semibold text-primary-dark">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2"
                         aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M8.5 9a3.5 3.5 0 1 1 6.3 2.1c-1.2 1.4-2.8 1.7-2.8 3.4M12 18h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Centre d'aide
                </span>

                <h2 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-text sm:text-4xl lg:text-5xl">
                    Vous avez des
                    <span class="text-primary">questions ?</span>
                </h2>

                <p class="mt-5 max-w-md text-base leading-8 text-muted">
                    Découvrez comment fonctionne la plateforme et
                    comment elle peut vous aider à avancer dans votre
                    parcours professionnel ou entrepreneurial.
                </p>

                <div class="mt-8">
                    <x-ui.button href="{{ route('guide') }}" size="lg">
                        Consulter le guide
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </x-ui.button>
                </div>

                <div class="mt-10 hidden rounded-2xl border border-border bg-primary-light/50 p-5 sm:block">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 10h8M8 14h5m-8 6 3.5-3H17a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3v11a3 3 0 0 0 3 3Z" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-text">
                                Chaque situation est différente
                            </p>
                            <p class="mt-1 text-sm leading-6 text-muted">
                                L'orientation permet d'identifier un parcours
                                adapté à vos besoins et à vos objectifs.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Colonne droite : questions --}}
            <div
                class="divide-y divide-border border-y border-border"
                x-data="{ active: 1 }"
            >
                {{-- Question 1 --}}
                <article class="py-2">
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 py-5 text-left"
                        @click="active = active === 1 ? null : 1"
                        :aria-expanded="active === 1"
                        aria-controls="faq-answer-1"
                    >
                        <span class="text-sm font-bold tabular-nums text-primary">01</span>

                        <span class="flex-1 font-semibold text-text sm:text-lg">
                            À qui s'adresse la plateforme ?
                        </span>

                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-border text-primary transition-all duration-200"
                            :class="{ 'rotate-45 border-primary bg-primary text-white': active === 1 }"
                            aria-hidden="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>

                    <div id="faq-answer-1" x-cloak x-show="active === 1" x-collapse>
                        <p class="pb-5 pl-9 leading-7 text-muted sm:pl-10">
                            Elle s'adresse aux personnes qui recherchent
                            un emploi ou une formation, aux porteurs de
                            projets entrepreneuriaux et aux entrepreneurs
                            qui souhaitent développer leur activité.
                        </p>
                    </div>
                </article>

                {{-- Question 2 --}}
                <article class="py-2">
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 py-5 text-left"
                        @click="active = active === 2 ? null : 2"
                        :aria-expanded="active === 2"
                        aria-controls="faq-answer-2"
                    >
                        <span class="text-sm font-bold tabular-nums text-primary">02</span>

                        <span class="flex-1 font-semibold text-text sm:text-lg">
                            Comment commencer mon parcours ?
                        </span>

                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-border text-primary transition-all duration-200"
                            :class="{ 'rotate-45 border-primary bg-primary text-white': active === 2 }"
                            aria-hidden="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>

                    <div id="faq-answer-2" x-cloak x-show="active === 2" x-collapse>
                        <p class="pb-5 pl-9 leading-7 text-muted sm:pl-10">
                            Cliquez sur « Commencer mon parcours », renseignez
                            les informations demandées, puis répondez aux
                            questions d'orientation pour poursuivre votre démarche.
                        </p>
                    </div>
                </article>

                {{-- Question 3 --}}
                <article class="py-2">
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 py-5 text-left"
                        @click="active = active === 3 ? null : 3"
                        :aria-expanded="active === 3"
                        aria-controls="faq-answer-3"
                    >
                        <span class="text-sm font-bold tabular-nums text-primary">03</span>

                        <span class="flex-1 font-semibold text-text sm:text-lg">
                            Quels sont les diagnostics proposés ?
                        </span>

                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-border text-primary transition-all duration-200"
                            :class="{ 'rotate-45 border-primary bg-primary text-white': active === 3 }"
                            aria-hidden="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>

                    <div id="faq-answer-3" x-cloak x-show="active === 3" x-collapse>
                        <p class="pb-5 pl-9 leading-7 text-muted sm:pl-10">
                            Trois parcours sont proposés : le diagnostic
                            professionnel, le diagnostic Primo-entrepreneur
                            et le diagnostic Entrepreneur 360°, destiné
                            aux entreprises déjà en activité.
                        </p>
                    </div>
                </article>

                {{-- Question 4 --}}
                <article class="py-2">
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 py-5 text-left"
                        @click="active = active === 4 ? null : 4"
                        :aria-expanded="active === 4"
                        aria-controls="faq-answer-4"
                    >
                        <span class="text-sm font-bold tabular-nums text-primary">04</span>

                        <span class="flex-1 font-semibold text-text sm:text-lg">
                            Dois-je déjà avoir une entreprise ?
                        </span>

                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-border text-primary transition-all duration-200"
                            :class="{ 'rotate-45 border-primary bg-primary text-white': active === 4 }"
                            aria-hidden="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>

                    <div id="faq-answer-4" x-cloak x-show="active === 4" x-collapse>
                        <p class="pb-5 pl-9 leading-7 text-muted sm:pl-10">
                            Non. Vous pouvez être à la recherche d'un emploi,
                            avoir une idée de création d'entreprise ou diriger
                            une entreprise existante. L'orientation vous aide
                            à identifier le parcours correspondant à votre situation.
                        </p>
                    </div>
                </article>

                {{-- Question 5 --}}
                <article class="py-2">
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 py-5 text-left"
                        @click="active = active === 5 ? null : 5"
                        :aria-expanded="active === 5"
                        aria-controls="faq-answer-5"
                    >
                        <span class="text-sm font-bold tabular-nums text-primary">05</span>

                        <span class="flex-1 font-semibold text-text sm:text-lg">
                            Que se passe-t-il après le diagnostic ?
                        </span>

                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-border text-primary transition-all duration-200"
                            :class="{ 'rotate-45 border-primary bg-primary text-white': active === 5 }"
                            aria-hidden="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>

                    <div id="faq-answer-5" x-cloak x-show="active === 5" x-collapse>
                        <p class="pb-5 pl-9 leading-7 text-muted sm:pl-10">
                            Les résultats permettent de mieux comprendre
                            vos compétences, vos besoins et vos priorités,
                            afin d'identifier les prochaines étapes
                            d'accompagnement envisageables.
                        </p>
                    </div>
                </article>

                {{-- Question 6 --}}
                <article class="py-2">
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 py-5 text-left"
                        @click="active = active === 6 ? null : 6"
                        :aria-expanded="active === 6"
                        aria-controls="faq-answer-6"
                    >
                        <span class="text-sm font-bold tabular-nums text-primary">06</span>

                        <span class="flex-1 font-semibold text-text sm:text-lg">
                            Comment obtenir plus d'informations ?
                        </span>

                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-border text-primary transition-all duration-200"
                            :class="{ 'rotate-45 border-primary bg-primary text-white': active === 6 }"
                            aria-hidden="true"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                        </span>
                    </button>

                    <div id="faq-answer-6" x-cloak x-show="active === 6" x-collapse>
                        <p class="pb-5 pl-9 leading-7 text-muted sm:pl-10">
                            Consultez le guide du bénéficiaire pour mieux
                            comprendre les étapes du parcours et les
                            informations à préparer.
                        </p>
                    </div>
                </article>
            </div>

        </div>
    </div>
</section>


{{-- Section : Appel à l'action avec image de fond --}}
<section id="cta-final" class="px-5 py-12 sm:py-20 lg:py-24">
    <div class="relative isolate mx-auto max-w-[1180px] overflow-hidden rounded-3xl bg-slate-900">

        {{-- Image de fond --}}
        <img
            src="/images/appel_a_laction.png"
            alt="appel_a_laction"
            aria-hidden="true"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            loading="lazy"
        >

        {{-- Voile sombre pour la lisibilité --}}
        <div class="absolute inset-0 -z-10 bg-slate-950/75"></div>

        {{-- Accent dégradé --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-slate-950/80 via-slate-900/55 to-primary/30"></div>

        {{-- Contenu --}}
        <div class="relative px-6 py-16 sm:px-10 sm:py-20 lg:px-16 lg:py-24">
            <div class="max-w-3xl">

                <h2 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Donnez vie à vos ambitions professionnelles.
                </h2>

                <p class="mt-6 max-w-2xl text-base leading-8 text-white/85 sm:text-lg">
                    Que vous souhaitiez trouver un emploi, préparer un projet
                    entrepreneurial ou faire évoluer votre entreprise,
                    commencez par mieux comprendre votre situation.
                </p>

                <div class="mt-9 flex flex-col gap-4 sm:flex-row sm:items-center">

                    <x-ui.button
                        href="#diagnostics"
                        variant="outline"
                        size="lg"
                        class="border-white bg-white text-primary-dark hover:border-white hover:bg-primary-light hover:text-primary-dark"
                    >
                        Commencer mon parcours
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </x-ui.button>

                    <x-ui.button
                        href="{{ route('guide') }}"
                        variant="ghost"
                        size="lg"
                        class="text-white hover:bg-white/10 hover:text-white"
                    >
                        Découvrir le guide
                    </x-ui.button>

                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-white/80">
                    <span class="inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 text-sky-300"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m5 12 4 4L19 6" />
                        </svg>
                        Un parcours adapté à votre situation
                    </span>

                    <span class="inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 text-sky-300"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m5 12 4 4L19 6" />
                        </svg>
                        Des objectifs mieux définis
                    </span>
                </div>

            </div>
        </div>
    </div>
</section>


@endsection
