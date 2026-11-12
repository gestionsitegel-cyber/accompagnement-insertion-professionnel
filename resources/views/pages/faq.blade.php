
@extends('layouts.public')

@section('title', 'Questions fréquentes | GEL Sud Bénin')

@section('content')


{{-- =========================================
     1. HERO — FAQ
     IMAGE DE FOND + CONTENU VISIBLE AU CHARGEMENT
========================================= --}}

<section class="relative isolate flex min-h-[520px] items-center overflow-hidden bg-primary-dark py-16 text-white sm:min-h-[580px] sm:py-20">

    {{-- IMAGE DE FOND --}}
    <div class="absolute inset-0 -z-20">
        <img
            src="{{ asset('images/faq-hero.png') }}"
            alt=""
            aria-hidden="true"
            fetchpriority="high"
            class="h-full w-full object-cover object-center"
        >
    </div>

    {{-- VOILE BLEU POUR LA LISIBILITÉ --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#003B58]/95 via-[#005477]/85 to-[#003B58]/60"></div>

    {{-- EFFETS VISUELS --}}
    <div class="pointer-events-none absolute -right-20 -top-32 -z-10 h-96 w-96 rounded-full bg-primary/20 blur-3xl"></div>

    <div class="pointer-events-none absolute -bottom-40 -left-20 -z-10 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="mx-auto w-full max-w-7xl px-6 sm:px-8">

        <div class="mx-auto max-w-3xl text-center">

            {{-- TITRE --}}
            <h1 class="text-4xl font-extrabold leading-[1.15] tracking-tight sm:text-5xl lg:text-6xl">

                Vous avez des questions ?

                <span class="mt-2 block text-sky-200">
                    Nous avons des réponses.
                </span>

            </h1>

            {{-- DESCRIPTION --}}
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-white/90 sm:text-lg sm:leading-9">
                Découvrez comment fonctionne GEL Sud Bénin,
                comprenez les différentes étapes de votre parcours
                et trouvez les informations nécessaires pour avancer
                dans votre projet professionnel ou entrepreneurial.
            </p>

            {{-- BOUTONS --}}
            <div class="mt-9 flex flex-col items-center justify-center gap-4 sm:flex-row">

                <a href="#questions"
                   class="inline-flex min-h-[56px] w-full items-center justify-center gap-3 rounded-xl bg-white px-7 py-4 font-bold text-primary-dark shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-sky-50 sm:w-auto">

                    Consulter les réponses

                    <span aria-hidden="true">↓</span>

                </a>

                <a href="{{ route('beneficiary.information') }}"
                   class="inline-flex min-h-[56px] w-full items-center justify-center gap-3 rounded-xl border border-white/40 bg-white/10 px-7 py-4 font-bold text-white backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/20 sm:w-auto">

                    Démarrer mon parcours

                    <span aria-hidden="true">→</span>

                </a>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     2. INTRODUCTION FAQ
========================================= --}}

<section class="bg-background py-16 sm:py-20">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:items-center">

            <div>

                <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                    Centre d'information
                </p>

                <h2 class="mt-4 text-3xl font-black leading-tight text-text sm:text-4xl">
                    Tout comprendre sur votre parcours
                </h2>

                <p class="mt-5 leading-8 text-muted">
                    GEL Sud Bénin met à votre disposition une plateforme
                    qui facilite l'orientation, le diagnostic et le suivi
                    des bénéficiaires.
                </p>

                <p class="mt-4 leading-8 text-muted">
                    Que vous soyez à la recherche d'un emploi,
                    porteur d'une idée d'entreprise ou entrepreneur
                    en activité, retrouvez ici les réponses aux questions
                    les plus fréquentes.
                </p>

                <a href="{{ route('beneficiary.information') }}"
                   class="mt-7 inline-flex items-center gap-2 font-bold text-primary-dark transition hover:gap-4">
                    Commencer mon parcours
                    <span aria-hidden="true">→</span>
                </a>

            </div>

            <div class="grid gap-4 sm:grid-cols-2">

                <div class="rounded-2xl border border-border bg-white p-7 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-2xl text-primary-dark">
                        <span>◎</span>
                    </div>
                    <h3 class="mt-5 font-extrabold text-text">
                        Orientation
                    </h3>
                    <p class="mt-2 text-sm leading-7 text-muted">
                        Identifier votre situation et déterminer
                        le parcours qui correspond à vos besoins.
                    </p>
                </div>

                <div class="rounded-2xl border border-border bg-white p-7 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-2xl text-primary-dark">
                        <span>◈</span>
                    </div>
                    <h3 class="mt-5 font-extrabold text-text">
                        Diagnostic
                    </h3>
                    <p class="mt-2 text-sm leading-7 text-muted">
                        Évaluer votre profil, vos capacités
                        et vos besoins de développement.
                    </p>
                </div>

                <div class="rounded-2xl border border-border bg-white p-7 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-2xl text-primary-dark">
                        <span>↗</span>
                    </div>
                    <h3 class="mt-5 font-extrabold text-text">
                        Accompagnement
                    </h3>
                    <p class="mt-2 text-sm leading-7 text-muted">
                        Bénéficier d'actions adaptées à votre
                        situation et à vos objectifs.
                    </p>
                </div>

                <div class="rounded-2xl border border-border bg-white p-7 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-2xl text-primary-dark">
                        <span>✓</span>
                    </div>
                    <h3 class="mt-5 font-extrabold text-text">
                        Suivi
                    </h3>
                    <p class="mt-2 text-sm leading-7 text-muted">
                        Suivre l'évolution de votre parcours
                        et les progrès réalisés.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>


{{-- =========================================
     3. QUESTIONS / RÉPONSES
========================================= --}}

<section id="questions" class="scroll-mt-24 bg-white py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="mx-auto max-w-2xl text-center">

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Foire aux questions
            </p>

            <h2 class="mt-4 text-3xl font-black text-text sm:text-4xl">
                Les réponses à vos interrogations
            </h2>

            <p class="mt-5 leading-8 text-muted">
                Retrouvez les informations essentielles
                pour mieux comprendre votre accompagnement
                avec GEL Sud Bénin.
            </p>

        </div>


        <div class="mx-auto mt-14 max-w-4xl space-y-12"
             x-data="{ active: 'general-1' }">


            {{-- CATÉGORIE 1 : GÉNÉRAL --}}

            <div>

                <div class="mb-5 flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-primary"></span>
                    <h3 class="text-xl font-extrabold text-text">
                        À propos de la plateforme
                    </h3>
                </div>

                <div class="divide-y divide-border border-y border-border">

                    {{-- Question 1 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'general-1' ? null : 'general-1'"
                                :aria-expanded="active === 'general-1'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                À quoi sert la plateforme GEL Sud Bénin ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'general-1' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'general-1'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            La plateforme est un outil d'orientation, de diagnostic,
                            de profilage et de suivi des bénéficiaires. Elle permet
                            de mieux comprendre les situations individuelles,
                            d'identifier les besoins et de faciliter la mise en place
                            d'un accompagnement adapté.
                        </div>

                    </div>


                    {{-- Question 2 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'general-2' ? null : 'general-2'"
                                :aria-expanded="active === 'general-2'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                À qui s'adresse la plateforme ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'general-2' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'general-2'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Elle s'adresse principalement aux personnes en recherche
                            d'emploi ou de formation, aux porteurs de projets
                            entrepreneuriaux ainsi qu'aux entrepreneurs et aux
                            entreprises qui souhaitent renforcer leurs capacités
                            et développer leurs activités.
                        </div>

                    </div>


                    {{-- Question 3 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'general-3' ? null : 'general-3'"
                                :aria-expanded="active === 'general-3'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                L'utilisation de la plateforme est-elle payante ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'general-3' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'general-3'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            La plateforme permet de renseigner vos informations
                            et de réaliser les étapes d'orientation et de diagnostic.
                            Les éventuelles conditions liées aux prestations
                            d'accompagnement sont communiquées par GEL Sud Bénin.
                        </div>

                    </div>

                </div>

            </div>


            {{-- CATÉGORIE 2 : ORIENTATION --}}

            <div>

                <div class="mb-5 flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-primary"></span>
                    <h3 class="text-xl font-extrabold text-text">
                        Orientation et parcours
                    </h3>
                </div>

                <div class="divide-y divide-border border-y border-border">

                    {{-- Question 4 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'orientation-1' ? null : 'orientation-1'"
                                :aria-expanded="active === 'orientation-1'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Comment savoir quel parcours me correspond ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'orientation-1' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'orientation-1'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Vous commencez par renseigner vos informations personnelles
                            et votre situation. Vous répondez ensuite à un questionnaire
                            d'orientation. Vos réponses permettent de déterminer
                            le parcours de diagnostic correspondant à votre profil.
                        </div>

                    </div>


                    {{-- Question 5 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'orientation-2' ? null : 'orientation-2'"
                                :aria-expanded="active === 'orientation-2'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Quels sont les différents parcours proposés ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'orientation-2' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'orientation-2'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            La plateforme propose plusieurs orientations :
                            le diagnostic professionnel pour les personnes en recherche
                            d'emploi ou de formation, le parcours primo-entrepreneur
                            pour les porteurs de projets et les entrepreneurs en phase
                            de démarrage, et le diagnostic Entrepreneur en Activité 360°
                            pour les entreprises déjà établies.
                        </div>

                    </div>


                    {{-- Question 6 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'orientation-3' ? null : 'orientation-3'"
                                :aria-expanded="active === 'orientation-3'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Puis-je choisir moi-même mon questionnaire ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'orientation-3' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'orientation-3'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Le parcours est déterminé à partir des informations
                            et des réponses fournies lors de l'orientation.
                            Cette démarche permet de vous proposer un diagnostic
                            cohérent avec votre situation et vos besoins.
                        </div>

                    </div>

                </div>

            </div>


            {{-- CATÉGORIE 3 : DIAGNOSTIC --}}

            <div>

                <div class="mb-5 flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-primary"></span>
                    <h3 class="text-xl font-extrabold text-text">
                        Diagnostic et évaluation
                    </h3>
                </div>

                <div class="divide-y divide-border border-y border-border">

                    {{-- Question 7 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'diagnostic-1' ? null : 'diagnostic-1'"
                                :aria-expanded="active === 'diagnostic-1'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                À quoi sert le diagnostic ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'diagnostic-1' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'diagnostic-1'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Le diagnostic permet d'évaluer votre situation,
                            vos compétences, vos pratiques et vos besoins.
                            Il constitue une base pour identifier les points forts,
                            les difficultés et les axes d'amélioration.
                        </div>

                    </div>


                    {{-- Question 8 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'diagnostic-2' ? null : 'diagnostic-2'"
                                :aria-expanded="active === 'diagnostic-2'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Combien de temps faut-il pour réaliser un diagnostic ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'diagnostic-2' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'diagnostic-2'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            La durée dépend du parcours et du nombre de questions
                            à renseigner. Prenez le temps de répondre avec précision
                            afin de permettre une meilleure compréhension
                            de votre situation.
                        </div>

                    </div>


                    {{-- Question 9 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'diagnostic-3' ? null : 'diagnostic-3'"
                                :aria-expanded="active === 'diagnostic-3'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Le diagnostic est-il la dernière étape ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'diagnostic-3' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'diagnostic-3'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Non. Le diagnostic constitue une étape d'évaluation.
                            Ses résultats peuvent servir de base à la définition
                            d'actions d'accompagnement, de formations et de suivi
                            en fonction de vos besoins.
                        </div>

                    </div>

                </div>

            </div>


            {{-- CATÉGORIE 4 : ACCOMPAGNEMENT --}}

            <div>

                <div class="mb-5 flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-primary"></span>
                    <h3 class="text-xl font-extrabold text-text">
                        Accompagnement et suivi
                    </h3>
                </div>

                <div class="divide-y divide-border border-y border-border">

                    {{-- Question 10 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'suivi-1' ? null : 'suivi-1'"
                                :aria-expanded="active === 'suivi-1'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Que se passe-t-il après mon diagnostic ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'suivi-1' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'suivi-1'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Les résultats permettent de mieux identifier
                            vos besoins et vos axes de progression.
                            Selon votre situation et les modalités de prise
                            en charge, des actions de formation, d'accompagnement
                            ou de suivi peuvent être envisagées.
                        </div>

                    </div>


                    {{-- Question 11 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'suivi-2' ? null : 'suivi-2'"
                                :aria-expanded="active === 'suivi-2'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Qui assure mon accompagnement ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'suivi-2' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'suivi-2'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            L'accompagnement est assuré par les intervenants
                            et les coachs mobilisés par GEL Sud Bénin,
                            selon les besoins identifiés et les actions retenues.
                        </div>

                    </div>


                    {{-- Question 12 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'suivi-3' ? null : 'suivi-3'"
                                :aria-expanded="active === 'suivi-3'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Puis-je suivre l'évolution de mon parcours ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'suivi-3' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'suivi-3'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            La plateforme permet de conserver un suivi du dossier,
                            des diagnostics et des actions d'accompagnement
                            enregistrées par les équipes habilitées.
                        </div>

                    </div>

                </div>

            </div>


            {{-- CATÉGORIE 5 : DOSSIER ET UTILISATION --}}

            <div>

                <div class="mb-5 flex items-center gap-3">
                    <span class="h-8 w-1 rounded-full bg-primary"></span>
                    <h3 class="text-xl font-extrabold text-text">
                        Dossier et utilisation de la plateforme
                    </h3>
                </div>

                <div class="divide-y divide-border border-y border-border">

                    {{-- Question 13 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'dossier-1' ? null : 'dossier-1'"
                                :aria-expanded="active === 'dossier-1'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Dois-je créer un compte pour commencer ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'dossier-1' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'dossier-1'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Non. Vous pouvez commencer votre parcours en renseignant
                            les informations demandées. La création d'un compte
                            bénéficiaire n'est pas nécessaire pour démarrer.
                        </div>

                    </div>


                    {{-- Question 14 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'dossier-2' ? null : 'dossier-2'"
                                :aria-expanded="active === 'dossier-2'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Puis-je reprendre mon parcours plus tard ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'dossier-2' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'dossier-2'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            La plateforme prévoit la reprise d'un dossier
                            déjà commencé. Si vous avez interrompu votre parcours,
                            utilisez l'espace « Déjà inscrit » pour accéder
                            au dispositif de reprise et retrouver votre dossier.
                        </div>

                    </div>


                    {{-- Question 15 --}}

                    <div class="py-5">

                        <button type="button"
                                @click="active = active === 'dossier-3' ? null : 'dossier-3'"
                                :aria-expanded="active === 'dossier-3'"
                                class="flex w-full items-center justify-between gap-5 text-left">

                            <span class="font-bold text-text transition hover:text-primary">
                                Mes informations sont-elles conservées ?
                            </span>

                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                                  :class="active === 'dossier-3' ? 'rotate-180 bg-primary text-white' : ''">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </span>

                        </button>

                        <div x-cloak x-show="active === 'dossier-3'" x-transition
                             class="pr-10 pt-4 text-sm leading-8 text-muted">
                            Les informations renseignées sont associées à votre
                            dossier afin de permettre le traitement et le suivi
                            de votre parcours. Leur consultation et leur utilisation
                            sont réservées aux personnes habilitées, dans le cadre
                            des activités de GEL Sud Bénin.
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     4. BESOIN D'AIDE ?
========================================= --}}

<section class="bg-background py-20 sm:py-24">

    <div class="mx-auto max-w-5xl px-6 sm:px-8">

        <div class="relative isolate overflow-hidden rounded-3xl bg-white px-7 py-12 text-center shadow-md sm:px-14 sm:py-16">

            <div class="absolute -right-20 -top-24 -z-10 h-64 w-64 rounded-full bg-primary-light blur-3xl"></div>

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-primary-light text-3xl text-primary-dark">
                ?
            </div>

            <p class="mt-7 text-sm font-black uppercase tracking-[0.2em] text-primary">
                Nous sommes à votre écoute
            </p>

            <h2 class="mt-4 text-3xl font-black text-text sm:text-4xl">
                Vous n'avez pas trouvé votre réponse ?
            </h2>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-muted">
                Notre équipe reste disponible pour vous apporter
                les informations nécessaires et vous orienter
                dans l'utilisation de la plateforme.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">

                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-7 py-4 font-bold text-white shadow-sm transition hover:-translate-y-1 hover:bg-primary-dark">
                    Nous contacter
                    <span aria-hidden="true">→</span>
                </a>

                <a href="{{ route('beneficiary.information') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-border bg-white px-7 py-4 font-bold text-text transition hover:border-primary hover:text-primary-dark">
                    Démarrer mon parcours
                </a>

            </div>

        </div>

    </div>

</section>

@endsection
