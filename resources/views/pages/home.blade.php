@extends('layouts.public')

@section('title', 'GEL Sud Bénin — Orientation, insertion et accompagnement')

@section('content')


{{-- =========================================
     HERO — IDENTITÉ VISUELLE GEL SUD BÉNIN
========================================= --}}


<section class="relative isolate flex min-h-[520px] items-center justify-center overflow-hidden bg-primary-dark px-5 py-10 text-center text-white sm:min-h-[540px] sm:px-8 sm:py-12 lg:min-h-[560px]">

    {{-- Image de fond : professionnels africains --}}
    <div
        class="absolute inset-0 -z-20 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/images/gel-sud-home-hero.jpg');"
        aria-hidden="true"
    ></div>

    {{-- Overlay horizontal : foncé à gauche, image visible à droite --}}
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

    {{-- Léger voile inférieur pour l'équilibre visuel --}}
    <div
        class="absolute inset-0 -z-10 bg-gradient-to-t from-primary-dark/40 via-transparent to-primary-dark/10"
        aria-hidden="true"
    ></div>

    {{-- Contenu principal --}}
    <div class="mx-auto w-full max-w-7xl">

        <div class="mx-auto max-w-3xl">

            {{-- Titre principal --}}
            <h1 class="mx-auto max-w-5xl text-4xl font-extrabold leading-[1.13] tracking-tight sm:text-5xl lg:text-6xl">

                Votre potentiel mérite

                <span class="text-primary-light">
                    un parcours
                </span>

                à sa mesure.

            </h1>

            {{-- Description --}}
            <p class="mx-auto mt-6 max-w-4xl text-base leading-8 text-white/90 sm:text-lg sm:leading-9">

                Que vous cherchiez votre voie professionnelle, souhaitiez entreprendre
                ou développer votre entreprise, GEL Sud Bénin vous aide à faire le point,
                à avancer et à transformer vos ambitions en actions concrètes.

            </p>

            {{-- Boutons d'action --}}
            <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">

                <a href="{{ route('beneficiary.information') }}"
                   class="group inline-flex items-center justify-center gap-3 rounded-xl bg-primary px-7 py-4 font-bold text-white shadow-lg shadow-black/10 transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark hover:shadow-xl">

                    Démarrer mon parcours

                    <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="M5 12h14M12 5l7 7-7 7"/>

                    </svg>

                </a>

                <a href="#notre-demarche"
                   class="inline-flex items-center justify-center rounded-xl border border-white/30 px-7 py-4 font-semibold text-white transition duration-300 hover:border-primary-light hover:bg-white/10 hover:text-primary-light">

                    Découvrir notre démarche

                </a>

            </div>

        </div>

    </div>

    {{-- Bandeau inférieur --}}
    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-primary-dark via-primary to-primary-light"></div>

</section>


{{-- =========================================
     INTRODUCTION / MISSION
========================================= --}}

<section id="mission" class="bg-white py-20 sm:py-24">

    <div class="mx-auto grid max-w-7xl gap-12 px-6 sm:px-8 lg:grid-cols-2 lg:items-center">

        {{-- Présentation de la mission --}}
        <div>

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Notre mission
            </p>

            <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-black leading-tight text-text sm:text-4xl">

                Révéler les capacités, accompagner les ambitions et créer des opportunités.

            </h2>

        </div>

        {{-- Description --}}
        <div class="space-y-5 text-base leading-8 text-muted">

            <p>
                Chaque personne possède des compétences, des expériences et des ambitions.
                Chaque entreprise porte une histoire, des défis et un potentiel de développement.
            </p>

            <p>
                Mais pour avancer, il faut parfois prendre du recul, mieux comprendre sa situation
                et identifier les bonnes orientations.
            </p>

            <p class="font-semibold text-primary-dark">

                C'est le rôle de GEL Sud Bénin : vous aider à faire le point, à identifier
                vos priorités et à construire un chemin d'évolution réaliste.

            </p>

        </div>

    </div>

</section>




{{-- =========================================
     DOMAINES D'INTERVENTION
     IDENTITÉ VISUELLE GEL SUD BÉNIN
========================================= --}}

<section id="nos-domaines" class="scroll-mt-24 bg-background py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        {{-- En-tête --}}
        <div class="mx-auto max-w-3xl text-center">

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Nos domaines d'intervention
            </p>

            <div class="mx-auto mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-black text-text sm:text-4xl">
                Trois chemins, une même ambition : vous faire progresser.
            </h2>

            <p class="mt-5 text-lg leading-8 text-muted">
                Selon votre situation, vos objectifs et votre niveau d'avancement,
                nous vous orientons vers le parcours le plus pertinent.
            </p>

        </div>

        {{-- Cartes des domaines --}}
        <div class="mt-14 grid gap-7 lg:grid-cols-3">

            {{-- Insertion professionnelle --}}
            <article id="insertion"
                     class="scroll-mt-28 group flex flex-col rounded-3xl border border-border bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-primary/40 hover:shadow-md">

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-primary-light text-primary-dark transition duration-300 group-hover:bg-primary group-hover:text-white">

                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="7" width="18" height="14" rx="2"/>
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/>
                    </svg>

                </div>

                <p class="mt-7 text-xs font-bold uppercase tracking-widest text-primary">
                    Parcours 01
                </p>

                <h3 class="mt-2 text-2xl font-black text-text">
                    Insertion professionnelle
                </h3>

                <p class="mt-4 flex-1 leading-7 text-muted">
                    Vous recherchez un emploi, une formation ou souhaitez mieux valoriser
                    vos compétences ? Nous vous aidons à faire le point sur votre profil
                    et vos perspectives professionnelles.
                </p>

                <ul class="mt-6 space-y-3 text-sm text-muted">

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Diagnostic de votre profil
                    </li>

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Identification des compétences
                    </li>

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Orientation et besoins de formation
                    </li>

                </ul>

                <a href="{{ route('beneficiary.information') }}"
                   class="mt-8 inline-flex items-center gap-2 font-bold text-primary-dark transition duration-300 hover:gap-4 hover:text-primary">

                    Découvrir mon parcours

                    <span aria-hidden="true">→</span>

                </a>

            </article>


            {{-- Primo entrepreneur --}}
            <article id="entrepreneuriat"
                     class="scroll-mt-28 group flex flex-col rounded-3xl border border-border bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-primary/40 hover:shadow-md">

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-primary-light text-primary-dark transition duration-300 group-hover:bg-primary group-hover:text-white">

                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3v18M3 12h18"/>
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 8 8 8m0-8-8 8"/>
                    </svg>

                </div>

                <p class="mt-7 text-xs font-bold uppercase tracking-widest text-primary">
                    Parcours 02
                </p>

                <h3 class="mt-2 text-2xl font-black text-text">
                    Entrepreneuriat
                </h3>

                <p class="mt-4 flex-1 leading-7 text-muted">
                    Vous avez une idée, un projet de création ou une activité récente ?
                    Nous vous aidons à évaluer votre profil entrepreneurial et à identifier
                    les prochaines étapes de votre projet.
                </p>

                <ul class="mt-6 space-y-3 text-sm text-muted">

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Évaluation de votre profil
                    </li>

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Analyse de la maturité du projet
                    </li>

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Identification des besoins d'appui
                    </li>

                </ul>

                <a href="{{ route('beneficiary.information') }}"
                   class="mt-8 inline-flex items-center gap-2 font-bold text-primary-dark transition duration-300 hover:gap-4 hover:text-primary">

                    Explorer mon projet

                    <span aria-hidden="true">→</span>

                </a>

            </article>


            {{-- Entreprises --}}
            <article id="entreprises"
                     class="scroll-mt-28 group flex flex-col rounded-3xl border border-border bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-primary/40 hover:shadow-md">

                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-primary-light text-primary-dark transition duration-300 group-hover:bg-primary group-hover:text-white">

                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/>
                        <path d="M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/>
                    </svg>

                </div>

                <p class="mt-7 text-xs font-bold uppercase tracking-widest text-primary">
                    Parcours 03
                </p>

                <h3 class="mt-2 text-2xl font-black text-text">
                    Développement des entreprises
                </h3>

                <p class="mt-4 flex-1 leading-7 text-muted">
                    Votre entreprise est déjà en activité ? Faites le point sur son
                    fonctionnement, sa gestion, sa gouvernance et ses perspectives
                    de croissance grâce au diagnostic Entrepreneur 360°.
                </p>

                <ul class="mt-6 space-y-3 text-sm text-muted">

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Diagnostic global de l'entreprise
                    </li>

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Analyse des pratiques de gestion
                    </li>

                    <li class="flex gap-3">
                        <span class="font-black text-primary">✓</span>
                        Identification des leviers de croissance
                    </li>

                </ul>

                <a href="{{ route('beneficiary.information') }}"
                   class="mt-8 inline-flex items-center gap-2 font-bold text-primary-dark transition duration-300 hover:gap-4 hover:text-primary">

                    Faire le point sur mon entreprise

                    <span aria-hidden="true">→</span>

                </a>

            </article>

        </div>

    </div>

</section>


{{-- =========================================
     PUBLICS CIBLES
     IDENTITÉ VISUELLE GEL SUD BÉNIN
========================================= --}}



<section class="bg-white py-20 sm:py-24">

    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-2 lg:items-center lg:gap-16">

        {{-- Présentation --}}
        <div>

            <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary">
                À qui s'adresse GEL Sud ?
            </p>

            <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-extrabold leading-tight text-text sm:text-4xl">
                À celles et ceux qui veulent construire la suite.
            </h2>

            <p class="mt-6 leading-8 text-muted">
                Que vous soyez au début d'une réflexion, en pleine transition
                professionnelle ou déjà engagé dans une activité économique,
                votre situation mérite une attention particulière.
            </p>

        </div>

        {{-- Profils accompagnés --}}
        <div class="grid gap-4 sm:grid-cols-2">

            {{-- Jeunes et diplômés --}}
            <article
                class="group relative isolate flex min-h-[260px] items-end overflow-hidden rounded-2xl bg-primary-dark p-6 text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
            >

                <div
                    class="absolute inset-0 -z-20 bg-cover bg-center transition duration-500 group-hover:scale-105"
                    style="background-image: url('{{ asset('images/gel-sud-jeunes-diplomes.jpg') }}');"
                    aria-hidden="true">
                </div>

                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-primary-dark/95 via-primary-dark/55 to-primary-dark/10"></div>

                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/30 bg-white/15 text-2xl backdrop-blur-sm">
                        🎓
                    </span>

                    <h3 class="mt-4 text-lg font-bold">
                        Jeunes et diplômés
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-white/85">
                        Pour mieux préparer son insertion et valoriser ses acquis.
                    </p>
                </div>

            </article>

            {{-- Personnes en transition --}}
            <article
                class="group relative isolate flex min-h-[260px] items-end overflow-hidden rounded-2xl bg-primary-dark p-6 text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
            >

                <div
                    class="absolute inset-0 -z-20 bg-cover bg-center transition duration-500 group-hover:scale-105"
                    style="background-image: url('{{ asset('images/gel-sud-transition-professionnelle.jpg') }}');"
                    aria-hidden="true">
                </div>

                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-primary-dark/95 via-primary-dark/55 to-primary-dark/10"></div>

                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/30 bg-white/15 text-2xl backdrop-blur-sm">
                        🧭
                    </span>

                    <h3 class="mt-4 text-lg font-bold">
                        Personnes en transition
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-white/85">
                        Pour clarifier son projet et envisager de nouvelles possibilités.
                    </p>
                </div>

            </article>

            {{-- Porteurs de projets --}}
            <article
                class="group relative isolate flex min-h-[260px] items-end overflow-hidden rounded-2xl bg-primary-dark p-6 text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
            >

                <div
                    class="absolute inset-0 -z-20 bg-cover bg-center transition duration-500 group-hover:scale-105"
                    style="background-image: url('{{ asset('images/gel-sud-porteurs-projets.jpg') }}');"
                    aria-hidden="true">
                </div>

                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-primary-dark/95 via-primary-dark/55 to-primary-dark/10"></div>

                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/30 bg-white/15 text-2xl backdrop-blur-sm">
                        💡
                    </span>

                    <h3 class="mt-4 text-lg font-bold">
                        Porteurs de projets
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-white/85">
                        Pour structurer une idée et préparer une activité.
                    </p>
                </div>

            </article>

            {{-- Entrepreneurs et PME --}}
            <article
                class="group relative isolate flex min-h-[260px] items-end overflow-hidden rounded-2xl bg-primary-dark p-6 text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
            >

                <div
                    class="absolute inset-0 -z-20 bg-cover bg-center transition duration-500 group-hover:scale-105"
                    style="background-image: url('{{ asset('images/gel-sud-entrepreneurs-pme.jpg') }}');"
                    aria-hidden="true">
                </div>

                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-primary-dark/95 via-primary-dark/55 to-primary-dark/10"></div>

                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/30 bg-white/15 text-2xl backdrop-blur-sm">
                        🏢
                    </span>

                    <h3 class="mt-4 text-lg font-bold">
                        Entrepreneurs et PME
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-white/85">
                        Pour mieux gérer, consolider et développer son entreprise.
                    </p>
                </div>

            </article>

        </div>

    </div>

</section>




{{-- =========================================
     NOTRE DÉMARCHE — GEL SUD BÉNIN
========================================= --}}

<section
    id="notre-demarche"
    class="relative isolate scroll-mt-24 overflow-hidden bg-primary-dark py-20 text-white sm:py-24"
>

    {{-- Image de fond --}}
    <div
        class="absolute inset-0 -z-20 bg-cover bg-center"
        style="background-image: url('{{ asset('images/gel-sud-demarche-background.jpg') }}');"
        aria-hidden="true">
    </div>

    {{-- Overlay bleu institutionnel --}}
    <div
        class="absolute inset-0 -z-10"
        style="background: linear-gradient(
            90deg,
            rgba(0, 65, 95, 0.94) 0%,
            rgba(0, 75, 110, 0.88) 45%,
            rgba(0, 70, 105, 0.78) 100%
        );"
        aria-hidden="true">
    </div>

    {{-- Contenu principal --}}
    <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8">

        {{-- En-tête --}}
        <div class="mx-auto max-w-3xl text-center">

            <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary-light">
                Notre démarche
            </p>

            <h2 class="mt-4 text-3xl font-extrabold leading-tight sm:text-4xl">
                On ne vous donne pas simplement un formulaire.
                On construit un parcours.
            </h2>

            <p class="mt-5 leading-8 text-white/85">
                Votre progression se construit étape par étape,
                en partant de votre situation réelle.
            </p>

        </div>

        {{-- Étapes du parcours --}}
        <div class="relative mt-16 grid gap-10 md:grid-cols-4">

            {{-- Ligne de progression --}}
            <div class="hidden h-px bg-white/35 md:absolute md:left-[12%] md:right-[12%] md:top-8 md:block"></div>

            {{-- Étape 01 --}}
            <div class="relative text-center">

                <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-xl bg-primary text-2xl font-extrabold text-white shadow-md">
                    01
                </div>

                <h3 class="mt-6 text-lg font-bold sm:text-xl">
                    Vous nous présentez votre situation
                </h3>

                <p class="mt-3 text-sm leading-7 text-white/85">
                    Vos informations, vos besoins et les objectifs que vous souhaitez atteindre.
                </p>

            </div>

            {{-- Étape 02 --}}
            <div class="relative text-center">

                <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-xl bg-white text-2xl font-extrabold text-primary-dark shadow-md">
                    02
                </div>

                <h3 class="mt-6 text-lg font-bold sm:text-xl">
                    Nous vous orientons
                </h3>

                <p class="mt-3 text-sm leading-7 text-white/85">
                    Un questionnaire permet d'identifier le parcours correspondant à votre situation.
                </p>

            </div>

            {{-- Étape 03 --}}
            <div class="relative text-center">

                <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-xl bg-primary-light text-2xl font-extrabold text-primary-dark shadow-md">
                    03
                </div>

                <h3 class="mt-6 text-lg font-bold sm:text-xl">
                    Nous réalisons votre diagnostic
                </h3>

                <p class="mt-3 text-sm leading-7 text-white/85">
                    Nous analysons votre profil, vos forces, vos besoins et vos axes de progression.
                </p>

            </div>

            {{-- Étape 04 --}}
            <div class="relative text-center">

                <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-xl border-2 border-primary bg-white/15 text-2xl font-extrabold text-primary-light shadow-md">
                    04
                </div>

                <h3 class="mt-6 text-lg font-bold sm:text-xl">
                    Nous vous accompagnons
                </h3>

                <p class="mt-3 text-sm leading-7 text-white/85">
                    Des actions de formation, de coaching et de suivi peuvent être mobilisées selon vos besoins.
                </p>

            </div>

        </div>

        {{-- Bouton d'action --}}
        <div class="mt-16 text-center">

            <a
                href="{{ route('beneficiary.information') }}"
                class="group inline-flex items-center gap-3 rounded-lg bg-primary px-8 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark"
            >
                Commencer mon parcours

                <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">
                    →
                </span>
            </a>

        </div>

    </div>

</section>



{{-- ACCOMPAGNEMENT HUMAIN --}}
<section class="bg-background py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-12 px-6 sm:px-8 lg:grid-cols-2 lg:items-center">

        {{-- Bloc institutionnel --}}
        <div class="relative overflow-hidden rounded-3xl bg-primary-dark p-8 text-white shadow-xl sm:p-12">

            <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full border-[28px] border-white/10"></div>

            <div class="absolute -bottom-20 -left-10 h-48 w-48 rounded-full border-[24px] border-primary/20"></div>

            <div class="relative">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary-light">
                    L'humain au cœur du parcours
                </p>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">
                    Un diagnostic est un point de départ. Pas une fin en soi.
                </h2>

                <p class="mt-6 leading-8 text-white/80">
                    Comprendre sa situation est essentiel. Mais le véritable changement
                    se construit dans la durée, avec des actions concrètes et un suivi adapté.
                </p>

                <div class="mt-8 inline-flex rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white">
                    Écouter · Orienter · Accompagner · Suivre
                </div>
            </div>
        </div>

        {{-- Contenu accompagnement --}}
        <div>
            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Au-delà du diagnostic
            </p>

            <h2 class="mt-4 text-3xl font-black leading-tight text-text sm:text-4xl">
                Avancer avec les bonnes personnes et les bonnes actions.
            </h2>

            <p class="mt-6 leading-8 text-muted">
                À l'issue du diagnostic, les besoins identifiés peuvent guider les actions
                d'accompagnement. Le parcours peut ainsi se poursuivre avec l'intervention
                d'un coach, des formations ou des actions ciblées.
            </p>

            <div class="mt-8 space-y-5">

                {{-- Suivi individualisé --}}
                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                        01
                    </div>

                    <div>
                        <h3 class="font-bold text-text">
                            Un suivi individualisé
                        </h3>

                        <p class="mt-1 text-sm leading-6 text-muted">
                            Des actions adaptées à votre situation et à vos priorités.
                        </p>
                    </div>
                </div>

                {{-- Actions concrètes --}}
                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary font-bold text-white">
                        02
                    </div>

                    <div>
                        <h3 class="font-bold text-text">
                            Des actions concrètes
                        </h3>

                        <p class="mt-1 text-sm leading-6 text-muted">
                            Des formations, des séances de coaching et des interventions ciblées.
                        </p>
                    </div>
                </div>

                {{-- Progression suivie --}}
                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                        03
                    </div>

                    <div>
                        <h3 class="font-bold text-text">
                            Une progression suivie
                        </h3>

                        <p class="mt-1 text-sm leading-6 text-muted">
                            Un dossier qui permet de garder le fil de votre parcours et de son évolution.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


{{-- FAQ --}}
<section id="faq" class="scroll-mt-24 bg-white py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-12 px-6 sm:px-8 lg:grid-cols-[0.8fr_1.2fr]">

        {{-- Introduction --}}
        <div>
            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Questions fréquentes
            </p>

            <h2 class="mt-4 text-3xl font-black text-text sm:text-4xl">
                Vous souhaitez en savoir plus ?
            </h2>

            <p class="mt-5 leading-8 text-muted">
                Voici quelques réponses pour mieux comprendre le fonctionnement
                de votre parcours avec GEL Sud Bénin.
            </p>

            <a href="{{ route('beneficiary.information') }}"
               class="mt-8 inline-flex items-center gap-2 font-bold text-primary-dark transition-all duration-300 hover:gap-4 hover:text-primary">
                Démarrer mon parcours
                <span aria-hidden="true">→</span>
            </a>
        </div>

        {{-- Questions / Réponses --}}
        <div x-data="{ active: 1 }" class="divide-y divide-border border-y border-border">

            {{-- Question 1 --}}
            <div class="py-5">
                <button type="button"
                        @click="active = active === 1 ? null : 1"
                        :aria-expanded="active === 1"
                        class="flex w-full items-center justify-between gap-5 text-left">

                    <span class="font-bold text-text transition hover:text-primary">
                        À qui s'adresse la plateforme ?
                    </span>

                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                          :class="active === 1 ? 'bg-primary text-white' : ''">

                        <svg class="h-4 w-4 transition-transform"
                             :class="active === 1 ? 'rotate-180' : ''"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>
                </button>

                <div x-cloak
                     x-show="active === 1"
                     x-transition
                     class="pr-10 pt-4 text-sm leading-7 text-muted">
                    La plateforme s'adresse aux personnes qui souhaitent améliorer leur situation professionnelle,
                    aux porteurs de projets entrepreneuriaux ainsi qu'aux entrepreneurs et entreprises
                    qui veulent renforcer leur développement.
                </div>
            </div>

            {{-- Question 2 --}}
            <div class="py-5">
                <button type="button"
                        @click="active = active === 2 ? null : 2"
                        :aria-expanded="active === 2"
                        class="flex w-full items-center justify-between gap-5 text-left">

                    <span class="font-bold text-text transition hover:text-primary">
                        Comment savoir quel parcours me correspond ?
                    </span>

                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                          :class="active === 2 ? 'bg-primary text-white' : ''">

                        <svg class="h-4 w-4 transition-transform"
                             :class="active === 2 ? 'rotate-180' : ''"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>
                </button>

                <div x-cloak
                     x-show="active === 2"
                     x-transition
                     class="pr-10 pt-4 text-sm leading-7 text-muted">
                    Vous commencez par renseigner vos informations et répondre à quelques questions
                    d'orientation. Vos réponses permettent de déterminer le parcours de diagnostic
                    correspondant à votre situation.
                </div>
            </div>

            {{-- Question 3 --}}
            <div class="py-5">
                <button type="button"
                        @click="active = active === 3 ? null : 3"
                        :aria-expanded="active === 3"
                        class="flex w-full items-center justify-between gap-5 text-left">

                    <span class="font-bold text-text transition hover:text-primary">
                        Le diagnostic est-il la dernière étape ?
                    </span>

                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                          :class="active === 3 ? 'bg-primary text-white' : ''">

                        <svg class="h-4 w-4 transition-transform"
                             :class="active === 3 ? 'rotate-180' : ''"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>
                </button>

                <div x-cloak
                     x-show="active === 3"
                     x-transition
                     class="pr-10 pt-4 text-sm leading-7 text-muted">
                    Non. Le diagnostic permet de mieux comprendre votre situation et vos besoins.
                    Il peut ensuite servir de base à un accompagnement, à des formations et à un suivi
                    de votre progression.
                </div>
            </div>

            {{-- Question 4 --}}
            <div class="py-5">
                <button type="button"
                        @click="active = active === 4 ? null : 4"
                        :aria-expanded="active === 4"
                        class="flex w-full items-center justify-between gap-5 text-left">

                    <span class="font-bold text-text transition hover:text-primary">
                        Dois-je créer un compte pour commencer ?
                    </span>

                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                          :class="active === 4 ? 'bg-primary text-white' : ''">

                        <svg class="h-4 w-4 transition-transform"
                             :class="active === 4 ? 'rotate-180' : ''"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>
                </button>

                <div x-cloak
                     x-show="active === 4"
                     x-transition
                     class="pr-10 pt-4 text-sm leading-7 text-muted">
                    Vous pouvez commencer votre parcours en renseignant vos informations.
                    La création d'un compte bénéficiaire n'est pas nécessaire pour démarrer.
                </div>
            </div>

            {{-- Question 5 --}}
            <div class="py-5">
                <button type="button"
                        @click="active = active === 5 ? null : 5"
                        :aria-expanded="active === 5"
                        class="flex w-full items-center justify-between gap-5 text-left">

                    <span class="font-bold text-text transition hover:text-primary">
                        Puis-je reprendre mon parcours plus tard ?
                    </span>

                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-light text-primary-dark transition"
                          :class="active === 5 ? 'bg-primary text-white' : ''">

                        <svg class="h-4 w-4 transition-transform"
                             :class="active === 5 ? 'rotate-180' : ''"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>
                </button>

                <div x-cloak
                     x-show="active === 5"
                     x-transition
                     class="pr-10 pt-4 text-sm leading-7 text-muted">
                    La reprise d'un parcours est prévue dans le fonctionnement de la plateforme.
                    Les modalités d'accès seront indiquées dans l'espace de reprise du dossier.
                </div>
            </div>

        </div>
    </div>
</section>



{{-- =========================================
     TÉMOIGNAGES DES BÉNÉFICIAIRES
========================================= --}}

<x-public.testimonials-carousel />



{{-- =========================================
     CTA FINAL — GEL SUD BÉNIN
========================================= --}}

<section id="contact" class="scroll-mt-24 bg-background px-5 py-16 sm:px-8 sm:py-20">

    <div class="relative isolate mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-primary-dark px-7 py-14 text-white shadow-md sm:px-12 sm:py-16 lg:px-16">

        {{-- Image de fond --}}
        <div
            class="absolute inset-0 -z-20 bg-cover bg-center"
            style="background-image: url('{{ asset('images/gel-sud-cta-background.jpg') }}');"
            aria-hidden="true">
        </div>

        {{-- Overlay bleu horizontal --}}
        <div
            class="absolute inset-0 -z-10"
            style="background: linear-gradient(
                90deg,
                rgba(0, 65, 95, 0.96) 0%,
                rgba(0, 75, 110, 0.91) 40%,
                rgba(0, 75, 110, 0.65) 70%,
                rgba(0, 55, 85, 0.30) 100%
            );"
            aria-hidden="true">
        </div>

        {{-- Décorations discrètes --}}
        <div class="pointer-events-none absolute -right-20 -top-28 h-72 w-72 rounded-full border-[35px] border-white/10"></div>

        <div class="pointer-events-none absolute -bottom-36 -left-20 h-80 w-80 rounded-full border-[35px] border-primary/15"></div>

        {{-- Contenu --}}
        <div class="relative z-10 max-w-2xl">

            <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary-light">
                Le prochain pas vous appartient
            </p>

            <h2 class="mt-5 text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                Votre projet mérite qu'on lui donne toutes ses chances.
            </h2>

            <p class="mt-6 max-w-xl text-base leading-8 text-white/90 sm:text-lg">
                Prenez quelques minutes pour présenter votre situation.
                Ensemble, nous pourrons identifier le parcours adapté à vos ambitions.
            </p>

            {{-- Bouton --}}
            <a
                href="{{ route('beneficiary.information') }}"
                class="group mt-8 inline-flex items-center justify-center gap-3 rounded-lg bg-primary px-8 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark"
            >
                Je démarre mon parcours

                <svg
                    class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

        </div>

    </div>

</section>

@endsection
