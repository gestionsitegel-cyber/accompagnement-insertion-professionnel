
@extends('layouts.public')

@section('title', 'Notre démarche | GEL SUD BÉNIN')

@section('content')



{{-- =========================================
     1. HERO — NOTRE DÉMARCHE
     IDENTITÉ VISUELLE GEL SUD BÉNIN
========================================= --}}

<section class="relative isolate flex min-h-[calc(100svh-80px)] items-start justify-center overflow-hidden bg-primary-dark px-5 py-12 text-center text-white sm:min-h-[calc(100svh-90px)] sm:px-8 sm:py-14">

    {{-- Image de fond --}}
    <div
        class="absolute inset-0 -z-20 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/images/gel-sud-demarche-hero.png');"
        aria-hidden="true"
    ></div>

    {{-- Overlay horizontal --}}
    <div
        class="absolute inset-0 -z-10"
        style="background: linear-gradient(
            90deg,
            rgba(0, 70, 105, 0.97) 0%,
            rgba(0, 85, 125, 0.91) 38%,
            rgba(0, 75, 110, 0.68) 65%,
            rgba(0, 55, 85, 0.18) 100%
        );"
        aria-hidden="true"
    ></div>

    {{-- Voile inférieur --}}
    <div
        class="absolute inset-0 -z-10 bg-gradient-to-t from-primary-dark/40 via-transparent to-primary-dark/10"
        aria-hidden="true"
    ></div>

    {{-- Contenu principal --}}
    <div class="mx-auto w-full max-w-7xl">

        <div class="mx-auto max-w-3xl">

            {{-- Titre principal --}}
            <h1 class="mx-auto max-w-5xl text-3xl font-extrabold leading-[1.13] tracking-tight sm:text-4xl md:text-5xl lg:text-5xl">

                Chaque parcours commence par

                <span class="text-primary-light">
                    une meilleure compréhension
                </span>

                de votre situation.

            </h1>

            {{-- Description --}}
            <p class="mx-auto mt-5 max-w-4xl text-sm leading-7 text-white/90 sm:mt-6 sm:text-base sm:leading-8 lg:text-lg">

                Chez GEL SUD BÉNIN, nous plaçons chaque bénéficiaire
                au centre de notre démarche. Nous identifions vos besoins,
                analysons votre situation et construisons avec vous
                un parcours d'accompagnement adapté à vos objectifs.

            </p>

            {{-- Boutons d'action --}}
            <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:mt-8 sm:flex-row sm:gap-4">

                <a href="{{ route('beneficiary.information') }}"
                   class="group inline-flex w-full items-center justify-center gap-3 rounded-xl bg-primary px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-black/10 transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark hover:shadow-xl sm:w-auto sm:px-7 sm:py-4 sm:text-base">

                    Démarrer mon parcours

                    <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="M5 12h14M12 5l7 7-7 7"/>

                    </svg>

                </a>

                <a href="#etapes"
                   class="inline-flex w-full items-center justify-center rounded-xl border border-white/30 px-6 py-3.5 text-sm font-semibold text-white transition duration-300 hover:border-primary-light hover:bg-white/10 hover:text-primary-light sm:w-auto sm:px-7 sm:py-4 sm:text-base">

                    Découvrir les étapes

                </a>

            </div>

        </div>

    </div>

    {{-- Bandeau inférieur --}}
    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-primary-dark via-primary to-primary-light"></div>

</section>




{{-- =========================================
     2. INTRODUCTION — NOTRE PHILOSOPHIE
========================================= --}}

<section class="bg-white py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        <div class="grid items-center gap-14 lg:grid-cols-2">

            {{-- Image --}}
            <div class="relative">
<div class="aspect-[5/4] overflow-hidden rounded-2xl bg-background shadow-sm">
    <img
        src="{{ asset('images/gel-sud-demarche-approche.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
</div>

                <div class="absolute -bottom-5 -right-5 hidden h-28 w-28 rounded-2xl border border-primary/20 bg-primary-light sm:flex sm:items-center sm:justify-center">
                    <span class="text-4xl font-extrabold text-primary">01</span>
                </div>
            </div>

            {{-- Texte --}}
            <div>

                <p class="text-sm font-bold uppercase tracking-[0.18em] text-primary-dark">
                    Une approche centrée sur vous
                </p>

                <h2 class="mt-4 text-3xl font-extrabold leading-tight text-text sm:text-4xl">
                    Comprendre avant d'agir, accompagner pour progresser.
                </h2>

                <p class="mt-6 leading-8 text-muted">
                    Chaque personne, chaque projet et chaque entreprise
                    possède une réalité qui lui est propre. C'est pourquoi
                    notre démarche ne repose pas sur des solutions standardisées.
                </p>

                <p class="mt-4 leading-8 text-muted">
                    Nous prenons le temps de comprendre votre situation,
                    vos expériences, vos ambitions et vos difficultés afin
                    d'identifier les réponses les plus pertinentes.
                </p>

                <p class="mt-4 leading-8 text-muted">
                    Notre objectif est de transformer vos besoins en
                    actions concrètes, avec un accompagnement progressif
                    et un suivi adapté à votre évolution.
                </p>

                <div class="mt-8 grid grid-cols-2 gap-5">

                    <div class="border-l-4 border-primary pl-4">
                        <p class="font-bold text-text">Écoute active</p>
                        <p class="mt-1 text-sm text-muted">Comprendre votre réalité.</p>
                    </div>

                    <div class="border-l-4 border-primary pl-4">
                        <p class="font-bold text-text">Solutions adaptées</p>
                        <p class="mt-1 text-sm text-muted">Agir selon vos besoins.</p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


{{-- =========================================
     3. LES ÉTAPES DE NOTRE DÉMARCHE
========================================= --}}

<section id="etapes" class="scroll-mt-24 bg-background py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        <div class="mx-auto max-w-3xl text-center">

            <p class="text-sm font-bold uppercase tracking-[0.18em] text-primary-dark">
                Notre processus d'accompagnement
            </p>

            <h2 class="mt-4 text-3xl font-extrabold text-text sm:text-4xl">
                Un parcours structuré en plusieurs étapes
            </h2>

            <p class="mt-5 leading-8 text-muted">
                De votre première prise de contact jusqu'au suivi
                de votre progression, chaque étape contribue
                à construire un accompagnement cohérent.
            </p>

        </div>


        <div class="mt-16 space-y-12">

            {{-- ÉTAPE 01 --}}
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                <div class="order-2 lg:order-1">

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-lg font-extrabold text-white">
                        01
                    </span>

                    <p class="mt-6 text-sm font-bold uppercase tracking-wider text-primary-dark">
                        Première étape
                    </p>

                    <h3 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
                        Accueil et identification des besoins
                    </h3>

                    <p class="mt-5 leading-8 text-muted">
                        Tout commence par la présentation de votre situation.
                        Vous partagez vos informations, vos expériences,
                        vos besoins et les objectifs que vous souhaitez atteindre.
                    </p>

                    <p class="mt-4 leading-8 text-muted">
                        Ces premiers éléments nous permettent de mieux
                        comprendre votre profil et de préparer votre orientation.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Informations personnelles</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Besoins</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Objectifs</span>
                    </div>

                </div>

                <div class="order-1 aspect-[5/3] overflow-hidden rounded-2xl border border-border bg-white shadow-sm lg:order-2">
                        <img
        src="{{ asset('images/gel_sud_accueil_identification_besoin.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

            </div>


            {{-- ÉTAPE 02 --}}
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                <div class="aspect-[5/3] overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
                    <img
        src="{{ asset('images/orientation_profilage.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

                <div>

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-dark text-lg font-extrabold text-white">
                        02
                    </span>

                    <p class="mt-6 text-sm font-bold uppercase tracking-wider text-primary-dark">
                        Deuxième étape
                    </p>

                    <h3 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
                        Orientation et profilage
                    </h3>

                    <p class="mt-5 leading-8 text-muted">
                        À travers un questionnaire d'orientation,
                        nous analysons votre situation afin de déterminer
                        le parcours le plus approprié.
                    </p>

                    <p class="mt-4 leading-8 text-muted">
                        Cette étape permet de distinguer les besoins
                        liés à l'insertion professionnelle, à la création
                        d'entreprise ou au développement d'une activité existante.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Orientation</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Profilage</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Parcours adapté</span>
                    </div>

                </div>

            </div>


            {{-- ÉTAPE 03 --}}
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                <div class="order-2 lg:order-1">

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-lg font-extrabold text-primary-dark">
                        03
                    </span>

                    <p class="mt-6 text-sm font-bold uppercase tracking-wider text-primary-dark">
                        Troisième étape
                    </p>

                    <h3 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
                        Diagnostic approfondi
                    </h3>

                    <p class="mt-5 leading-8 text-muted">
                        Une fois votre parcours identifié, nous réalisons
                        un diagnostic plus approfondi pour évaluer vos
                        compétences, vos capacités, vos ressources
                        et les difficultés que vous rencontrez.
                    </p>

                    <p class="mt-4 leading-8 text-muted">
                        Pour les entrepreneurs, cette analyse peut porter
                        sur la gestion, la gouvernance, les finances,
                        les opérations et les perspectives de développement.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Analyse</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Évaluation</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Axes de progression</span>
                    </div>

                </div>

                <div class="order-1 aspect-[5/3] overflow-hidden rounded-2xl border border-border bg-white shadow-sm lg:order-2">
                     <img
        src="{{ asset('images/diagnostic_approfondis.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

            </div>


            {{-- ÉTAPE 04 --}}
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                <div class="aspect-[5/3] overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
                      <img
        src="{{ asset('images/construction_plan_action.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

                <div>

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-lg font-extrabold text-white">
                        04
                    </span>

                    <p class="mt-6 text-sm font-bold uppercase tracking-wider text-primary-dark">
                        Quatrième étape
                    </p>

                    <h3 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
                        Construction du parcours d'accompagnement
                    </h3>

                    <p class="mt-5 leading-8 text-muted">
                        À partir des résultats du diagnostic, nous identifions
                        les priorités et les actions susceptibles de répondre
                        à vos besoins.
                    </p>

                    <p class="mt-4 leading-8 text-muted">
                        Le parcours peut mobiliser différentes formes
                        d'appui : formation, coaching, conseil,
                        renforcement des capacités ou accompagnement technique.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Plan d'action</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Formation</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Coaching</span>
                    </div>

                </div>

            </div>


            {{-- ÉTAPE 05 --}}
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                <div class="order-2 lg:order-1">

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-dark text-lg font-extrabold text-white">
                        05
                    </span>

                    <p class="mt-6 text-sm font-bold uppercase tracking-wider text-primary-dark">
                        Cinquième étape
                    </p>

                    <h3 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
                        Mise en œuvre des actions
                    </h3>

                    <p class="mt-5 leading-8 text-muted">
                        Les actions définies sont progressivement mises
                        en œuvre en fonction des priorités, des ressources
                        disponibles et de la situation du bénéficiaire.
                    </p>

                    <p class="mt-4 leading-8 text-muted">
                        Notre approche privilégie des interventions
                        concrètes qui permettent de développer les
                        compétences, de consolider les projets et
                        d'améliorer les pratiques professionnelles.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Intervention</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Renforcement des capacités</span>
                    </div>

                </div>

                <div class="order-1 aspect-[5/3] overflow-hidden rounded-2xl border border-border bg-white shadow-sm lg:order-2">
                    <img
        src="{{ asset('images/mise_en_oeuvre_action.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

            </div>


            {{-- ÉTAPE 06 --}}
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">

                <div class="aspect-[5/3] overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
                          <img
        src="{{ asset('images/suivi_evaluation.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

                <div>

                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-light text-lg font-extrabold text-primary-dark">
                        06
                    </span>

                    <p class="mt-6 text-sm font-bold uppercase tracking-wider text-primary-dark">
                        Sixième étape
                    </p>

                    <h3 class="mt-3 text-2xl font-extrabold text-text sm:text-3xl">
                        Suivi et évaluation de la progression
                    </h3>

                    <p class="mt-5 leading-8 text-muted">
                        L'accompagnement ne s'arrête pas à la réalisation
                        d'une formation ou d'une intervention.
                        Nous assurons un suivi de l'évolution du bénéficiaire
                        et des actions engagées.
                    </p>

                    <p class="mt-4 leading-8 text-muted">
                        Ce suivi permet d'apprécier les progrès,
                        d'identifier les éventuels besoins complémentaires
                        et d'adapter les prochaines interventions.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Suivi</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Évaluation</span>
                        <span class="rounded-full bg-primary-light px-4 py-2 text-xs font-semibold text-primary-dark">Progression</span>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


{{-- =========================================
     4. UNE DÉMARCHE ADAPTÉE À CHAQUE PROFIL
========================================= --}}

<section class="bg-white py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        <div class="mx-auto max-w-3xl text-center">

            <p class="text-sm font-bold uppercase tracking-[0.18em] text-primary-dark">
                Des parcours différenciés
            </p>

            <h2 class="mt-4 text-3xl font-extrabold text-text sm:text-4xl">
                Chaque situation mérite un accompagnement adapté.
            </h2>

            <p class="mt-5 leading-8 text-muted">
                Nos interventions tiennent compte de votre profil,
                de votre niveau de maturité et de vos objectifs.
            </p>

        </div>

        <div class="mt-14 grid gap-8 md:grid-cols-3">

            {{-- Profil 01 --}}
            <article class="group overflow-hidden rounded-2xl border border-border bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-md">

                <div class="aspect-[5/3] bg-background">
                     <img
        src="{{ asset('images/insertion_pro.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

                <div class="p-7">

                    <span class="text-xs font-bold uppercase tracking-wider text-primary-dark">
                        Profil 01
                    </span>

                    <h3 class="mt-3 text-xl font-extrabold text-text">
                        Insertion professionnelle
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-muted">
                        Pour les personnes qui souhaitent développer
                        leurs compétences, renforcer leur employabilité
                        et accéder à des opportunités professionnelles.
                    </p>

                </div>
            </article>


            {{-- Profil 02 --}}
            <article class="group overflow-hidden rounded-2xl border border-border bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-md">

                <div class="aspect-[5/3] bg-background">
                                         <img
        src="{{ asset('images/entreprenariat_creation.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >

                </div>

                <div class="p-7">

                    <span class="text-xs font-bold uppercase tracking-wider text-primary-dark">
                        Profil 02
                    </span>

                    <h3 class="mt-3 text-xl font-extrabold text-text">
                        Entrepreneuriat et création
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-muted">
                        Pour les porteurs de projets qui souhaitent
                        structurer leurs idées, renforcer leur profil
                        entrepreneurial et développer leur activité.
                    </p>

                </div>
            </article>


            {{-- Profil 03 --}}
            <article class="group overflow-hidden rounded-2xl border border-border bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-md">

                <div class="aspect-[5/3] bg-background">
                     <img
        src="{{ asset('images/developpement_entreprise.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
                </div>

                <div class="p-7">

                    <span class="text-xs font-bold uppercase tracking-wider text-primary-dark">
                        Profil 03
                    </span>

                    <h3 class="mt-3 text-xl font-extrabold text-text">
                        Développement des entreprises
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-muted">
                        Pour les entrepreneurs en activité qui souhaitent
                        améliorer leur organisation, leur gestion
                        et leurs performances.
                    </p>

                </div>
            </article>

        </div>

    </div>
</section>


{{-- =========================================
     5. NOS PRINCIPES D'ACCOMPAGNEMENT
========================================= --}}

<section class="bg-background py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        <div class="grid items-center gap-12 lg:grid-cols-2">

            <div>

                <p class="text-sm font-bold uppercase tracking-[0.18em] text-primary-dark">
                    Nos engagements
                </p>

                <h2 class="mt-4 text-3xl font-extrabold leading-tight text-text sm:text-4xl">
                    Une démarche fondée sur des principes essentiels.
                </h2>

                <p class="mt-5 leading-8 text-muted">
                    La qualité de l'accompagnement repose autant
                    sur la pertinence des actions que sur la manière
                    dont elles sont construites et mises en œuvre.
                </p>

                <div class="mt-9 space-y-6">

                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">
                            <span class="text-xl font-bold">01</span>
                        </span>
                        <div>
                            <h3 class="font-bold text-text">Écoute et proximité</h3>
                            <p class="mt-1 text-sm leading-7 text-muted">
                                Prendre en compte la réalité et les attentes de chaque bénéficiaire.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">
                            <span class="text-xl font-bold">02</span>
                        </span>
                        <div>
                            <h3 class="font-bold text-text">Personnalisation</h3>
                            <p class="mt-1 text-sm leading-7 text-muted">
                                Proposer des réponses adaptées aux profils et aux besoins identifiés.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">
                            <span class="text-xl font-bold">03</span>
                        </span>
                        <div>
                            <h3 class="font-bold text-text">Progressivité</h3>
                            <p class="mt-1 text-sm leading-7 text-muted">
                                Avancer par étapes cohérentes et construire des solutions durables.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">
                            <span class="text-xl font-bold">04</span>
                        </span>
                        <div>
                            <h3 class="font-bold text-text">Suivi continu</h3>
                            <p class="mt-1 text-sm leading-7 text-muted">
                                Évaluer les évolutions et ajuster les actions en fonction des résultats.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

            <div class="aspect-[5/4] overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
                <img
        src="{{ asset('images/principes_accomapgnement.png') }}"
        alt="Un conseiller GEL SUD BÉNIN échange avec une bénéficiaire pour identifier ses besoins et construire son parcours d'accompagnement."
        class="h-full w-full object-cover object-center"
        loading="lazy"
    >
            </div>

        </div>

    </div>
</section>


{{-- =========================================
     6. CTA — COMMENCER SON PARCOURS
========================================= --}}

<section class="relative isolate overflow-hidden bg-primary-dark py-20 text-white sm:py-24">

    <div class="absolute -right-20 -top-28 -z-10 h-80 w-80 rounded-full bg-primary/20 blur-3xl"></div>
    <div class="absolute -bottom-32 -left-20 -z-10 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-4xl px-5 text-center sm:px-8">

        <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary-light">
            Votre prochaine étape commence ici
        </p>

        <h2 class="mt-5 text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
            Construisons ensemble un parcours adapté à vos ambitions.
        </h2>

        <p class="mx-auto mt-6 max-w-2xl leading-8 text-white/85">
            Que vous souhaitiez accéder à un emploi, concrétiser
            une idée d'entreprise ou développer votre activité,
            commencez par nous présenter votre situation.
        </p>

        <div class="mt-9">
            <a href="{{ route('beneficiary.information') }}"
               class="group inline-flex items-center gap-3 rounded-lg bg-primary px-8 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark">

                Démarrer mon parcours

                <span class="transition-transform duration-300 group-hover:translate-x-1">
                    →
                </span>
            </a>
        </div>

    </div>
</section>

@endsection
