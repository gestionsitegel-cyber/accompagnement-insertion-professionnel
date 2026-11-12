
@extends('layouts.public')

@section('title', 'Nos domaines d’intervention — GEL Sud Bénin')

@section('content')



{{-- =========================================
     1. HERO — NOS DOMAINES D'INTERVENTION
     Identité visuelle : GEL SUD BÉNIN
========================================= --}}

<section class="relative isolate flex min-h-[650px] items-start justify-center overflow-hidden bg-primary-dark px-5 py-5 text-center text-white sm:px-8 sm:py-10 lg:min-h-[300px]">

    {{-- Image de fond : environnement professionnel africain --}}
    <div
        class="absolute inset-0 -z-10 bg-cover bg-center bg-no-repeat"
        style="background-image:
            linear-gradient(
                180deg,
                rgba(0, 65, 95, 0.78) 0%,
                rgba(0, 75, 110, 0.84) 55%,
                rgba(0, 55, 85, 0.94) 100%
            ),
            url('https://www.nyotafundproject.site/assets/hero-image-DnkwTGqq.jpg');"
        aria-hidden="true"
    ></div>

    {{-- Contenu principal --}}
    <div class="relative z-10 mx-auto w-full max-w-6xl">

        {{-- Titre principal --}}
        <h1 class="mx-auto max-w-5xl text-4xl font-extrabold leading-[1.15] tracking-tight sm:text-5xl md:text-6xl lg:text-7xl">

            Des compétences à révéler.

            <span class="mt-3 block text-primary-light">
                Des projets à construire.
            </span>

        </h1>

        {{-- Description --}}
        <p class="mx-auto mt-8 max-w-3xl text-base leading-8 text-white/90 sm:text-lg sm:leading-9">

            De l'insertion professionnelle à l'entrepreneuriat,
            jusqu'au développement des entreprises, nous accompagnons
            chaque personne et chaque organisation selon sa situation,
            ses ambitions et ses besoins.

        </p>

        {{-- Boutons d'action --}}
        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">

            {{-- Action principale --}}
            <a
                href="{{ route('beneficiary.information') }}"
                class="group inline-flex w-full items-center justify-center gap-3 rounded-lg bg-primary px-8 py-4 font-bold text-white shadow-md transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark sm:w-auto"
            >
                Découvrir mon parcours

                <span class="text-xl transition-transform duration-300 group-hover:translate-x-1">
                    →
                </span>
            </a>

            {{-- Action secondaire --}}
            <a
                href="#domaines"
                class="inline-flex w-full items-center justify-center gap-3 rounded-lg border border-white/40 bg-white/10 px-8 py-4 font-semibold text-white transition-all duration-300 hover:bg-white hover:text-primary-dark sm:w-auto"
            >
                Nos domaines

                <span class="text-lg">↓</span>
            </a>

        </div>


    </div>


</section>



{{-- =========================================
     2. INTRODUCTION
========================================= --}}

<section class="bg-white py-20 sm:py-24">

    <div class="mx-auto grid max-w-7xl gap-12 px-6 sm:px-8 lg:grid-cols-2 lg:items-center">

        <div>

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Une approche adaptée à votre situation
            </p>

            <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-black leading-tight text-text sm:text-4xl">
                Chaque situation mérite une orientation pertinente.
            </h2>

        </div>

        <div class="space-y-5 text-base leading-8 text-muted">

            <p>
                Les besoins d'une personne en recherche d'emploi ne sont pas
                les mêmes que ceux d'un porteur de projet ou d'un entrepreneur
                qui souhaite développer son activité.
            </p>

            <p>
                C'est pourquoi GEL Sud Bénin distingue trois grands domaines
                d'intervention, avec des approches de diagnostic et
                d'accompagnement adaptées.
            </p>

            <p class="font-semibold text-primary-dark">
                Notre objectif : comprendre votre situation avant de définir
                les pistes d'évolution les plus pertinentes.
            </p>

        </div>

    </div>

</section>


{{-- =========================================
     3. INSERTION PROFESSIONNELLE
========================================= --}}

<section id="domaines" class="scroll-mt-24 bg-background py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">

            {{-- Contenu --}}
            <div>

                <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                    Domaine 01
                </p>

                <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

                <h2 class="mt-5 text-3xl font-black leading-tight text-text sm:text-4xl">
                    Insertion professionnelle
                </h2>

                <p class="mt-6 text-lg leading-8 text-muted">
                    Construire un projet professionnel cohérent, valoriser
                    ses compétences et identifier les opportunités adaptées
                    à son profil.
                </p>

                <p class="mt-4 leading-8 text-muted">
                    Que vous soyez jeune diplômé, demandeur d'emploi ou
                    en transition professionnelle, la première étape consiste
                    à mieux comprendre votre situation et votre potentiel.
                </p>

                <div class="mt-8 space-y-4">

                    <div class="flex gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                            01
                        </div>
                        <div>
                            <h3 class="font-bold text-text">Diagnostic du profil</h3>
                            <p class="mt-1 text-sm leading-6 text-muted">
                                Identifier les compétences, expériences et capacités professionnelles.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                            02
                        </div>
                        <div>
                            <h3 class="font-bold text-text">Orientation professionnelle</h3>
                            <p class="mt-1 text-sm leading-6 text-muted">
                                Identifier les pistes d'emploi et les perspectives adaptées.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                            03
                        </div>
                        <div>
                            <h3 class="font-bold text-text">Identification des besoins de formation</h3>
                            <p class="mt-1 text-sm leading-6 text-muted">
                                Déterminer les compétences à renforcer pour progresser.
                            </p>
                        </div>
                    </div>

                </div>

                <a href="{{ route('beneficiary.information') }}"
                   class="mt-9 inline-flex items-center gap-3 rounded-xl bg-primary px-6 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-primary-dark">
                    Démarrer mon parcours
                    <span>→</span>
                </a>

            </div>

            {{-- Illustration --}}
            <div class="relative">

                <div class="absolute -right-4 -top-4 h-28 w-28 rounded-3xl border-2 border-primary/30"></div>

                <div class="relative overflow-hidden rounded-3xl border border-border bg-white p-3 shadow-md">

                    <img
                        src="/images/insertion_professionnelle.png"
                        alt="Échange professionnel autour de l'insertion et du développement des compétences"
                        class="h-[420px] w-full rounded-2xl object-cover"
                        loading="lazy"
                    >

                    <div class="absolute bottom-7 left-7 right-7 rounded-2xl border border-white/30 bg-primary-dark/90 p-6 text-white backdrop-blur-md">

                        <p class="text-xs font-bold uppercase tracking-widest text-primary-light">
                            Notre priorité
                        </p>

                        <p class="mt-2 text-xl font-black">
                            Révéler les compétences et ouvrir des perspectives.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     4. ENTREPRENEURIAT
========================================= --}}

<section id="entrepreneuriat" class="scroll-mt-24 bg-white py-20 sm:py-24">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 sm:px-8 lg:grid-cols-2 lg:gap-16">

        {{-- Illustration --}}
        <div class="relative order-2 lg:order-1">

            <div class="absolute -bottom-4 -left-4 h-28 w-28 rounded-3xl border-2 border-primary/30"></div>

            <div class="relative overflow-hidden rounded-3xl border border-border bg-white p-3 shadow-md">

                <img
                    src="/images/diagnostic_primo_entrepreneur.png"
                    alt="Entrepreneurs travaillant sur la structuration de leur projet"
                    class="h-[420px] w-full rounded-2xl object-cover"
                    loading="lazy"
                >

                <div class="absolute bottom-7 left-7 right-7 rounded-2xl border border-white/30 bg-primary-dark/90 p-6 text-white backdrop-blur-md">

                    <p class="text-xs font-bold uppercase tracking-widest text-primary-light">
                        Notre priorité
                    </p>

                    <p class="mt-2 text-xl font-black">
                        Transformer les idées en projets structurés.
                    </p>

                </div>

            </div>

        </div>

        {{-- Contenu --}}
        <div class="order-1 lg:order-2">

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Domaine 02
            </p>

            <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-black leading-tight text-text sm:text-4xl">
                Entrepreneuriat
            </h2>

            <p class="mt-6 text-lg leading-8 text-muted">
                Vous avez une idée, souhaitez créer une activité ou avez
                récemment lancé votre entreprise ? Votre projet mérite
                d'être évalué et préparé avec méthode.
            </p>

            <p class="mt-4 leading-8 text-muted">
                Notre approche permet de mieux comprendre votre profil
                entrepreneurial, votre niveau de préparation et les besoins
                nécessaires pour avancer.
            </p>

            <div class="mt-8 space-y-4">

                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                        01
                    </div>
                    <div>
                        <h3 class="font-bold text-text">Évaluation du profil entrepreneurial</h3>
                        <p class="mt-1 text-sm leading-6 text-muted">
                            Identifier les aptitudes, motivations et capacités entrepreneuriales.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                        02
                    </div>
                    <div>
                        <h3 class="font-bold text-text">Analyse de la maturité du projet</h3>
                        <p class="mt-1 text-sm leading-6 text-muted">
                            Apprécier le niveau de préparation et les étapes déjà franchies.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-light font-bold text-primary-dark">
                        03
                    </div>
                    <div>
                        <h3 class="font-bold text-text">Identification des besoins d'appui</h3>
                        <p class="mt-1 text-sm leading-6 text-muted">
                            Faire ressortir les besoins de formation, de conseil et d'accompagnement.
                        </p>
                    </div>
                </div>

            </div>

            <a href="{{ route('beneficiary.information') }}"
               class="mt-9 inline-flex items-center gap-3 rounded-xl bg-primary px-6 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-primary-dark">
                Explorer mon projet
                <span>→</span>
            </a>

        </div>

    </div>

</section>


{{-- =========================================
     5. DÉVELOPPEMENT DES ENTREPRISES
========================================= --}}

<section id="entreprises" class="scroll-mt-24 bg-background py-20 sm:py-24">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 sm:px-8 lg:grid-cols-2 lg:gap-16">

        <div>

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Domaine 03
            </p>

            <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-black leading-tight text-text sm:text-4xl">
                Développement des entreprises
            </h2>

            <p class="mt-6 text-lg leading-8 text-muted">
                Une entreprise en activité doit régulièrement évaluer
                ses pratiques, ses performances et ses perspectives
                pour consolider son développement.
            </p>

            <p class="mt-4 leading-8 text-muted">
                Grâce au diagnostic Entrepreneur 360°, GEL Sud Bénin
                propose une lecture globale de l'entreprise pour identifier
                ses forces, ses difficultés et ses axes de progression.
            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">

    @foreach ([
        ['01', 'Vision stratégique', 'Clarifier les orientations et les objectifs.'],
        ['02', 'Gouvernance', 'Examiner l’organisation et la prise de décision.'],
        ['03', 'Gestion financière', 'Évaluer les pratiques financières.'],
        ['04', 'Opérations', 'Analyser les processus et les activités.'],
        ['05', 'Marché et commercial', 'Examiner le positionnement et les débouchés.'],
        ['06', 'Développement', 'Identifier les leviers de croissance.']
    ] as $item)

        <div class="rounded-2xl border border-border bg-white p-5 transition duration-300 hover:border-primary/40 hover:shadow-sm">

            <span class="text-xs font-black tracking-widest text-primary">
                {{ $item[0] }}
            </span>

            <h3 class="mt-2 font-bold text-text">
                {{ $item[1] }}
            </h3>

            <p class="mt-2 text-sm leading-6 text-muted">
                {{ $item[2] }}
            </p>

        </div>

    @endforeach

</div>

            <a href="{{ route('beneficiary.information') }}"
               class="mt-9 inline-flex items-center gap-3 rounded-xl bg-primary px-6 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-primary-dark">
                Faire le point sur mon entreprise
                <span>→</span>
            </a>

        </div>

        <div class="relative">

            <div class="absolute -right-4 -top-4 h-28 w-28 rounded-3xl border-2 border-primary/30"></div>

            <div class="relative overflow-hidden rounded-3xl border border-border bg-white p-3 shadow-md">

                <img
                    src="/images/diagnostic_entrepreneur_360.png"
                    alt="Équipe en réunion de travail pour le développement de son entreprise"
                    class="h-[480px] w-full rounded-2xl object-cover"
                    loading="lazy"
                >

                <div class="absolute bottom-7 left-7 right-7 rounded-2xl border border-white/30 bg-primary-dark/90 p-6 text-white backdrop-blur-md">

                    <p class="text-xs font-bold uppercase tracking-widest text-primary-light">
                        Diagnostic Entrepreneur 360°
                    </p>

                    <p class="mt-2 text-xl font-black">
                        Comprendre l'entreprise dans toutes ses dimensions.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     6. UNE APPROCHE TRANSVERSALE
========================================= --}}

<section class="bg-white py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="mx-auto max-w-3xl text-center">

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Notre approche
            </p>

            <div class="mx-auto mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

            <h2 class="mt-5 text-3xl font-black text-text sm:text-4xl">
                Un diagnostic pour comprendre. Un accompagnement pour progresser.
            </h2>

            <p class="mt-5 text-lg leading-8 text-muted">
                Quel que soit votre domaine, notre démarche repose sur
                la compréhension de votre situation et la construction
                de réponses adaptées à vos besoins.
            </p>

        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ([
                ['01', 'Écouter et comprendre', 'Prendre connaissance de votre situation, de vos besoins et de vos ambitions.'],
                ['02', 'Orienter et diagnostiquer', 'Identifier le parcours et les dimensions à approfondir.'],
                ['03', 'Former et accompagner', 'Mobiliser les actions pertinentes selon les besoins identifiés.'],
                ['04', 'Suivre et progresser', 'Documenter les actions et suivre votre évolution.']
            ] as $step)

                <article class="rounded-2xl border border-border bg-background p-7 transition duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-md">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-lg font-black text-white">
                        {{ $step[0] }}
                    </div>

                    <h3 class="mt-6 text-lg font-black text-text">
                        {{ $step[1] }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-muted">
                        {{ $step[2] }}
                    </p>

                </article>

            @endforeach

        </div>

        <div class="mt-12 text-center">

            <a href="{{ route('demarche') }}"
               class="inline-flex items-center gap-3 font-bold text-primary-dark transition hover:gap-5 hover:text-primary">
                Comprendre notre démarche
                <span>→</span>
            </a>

        </div>

    </div>

</section>




{{-- =========================================
     7. CTA FINAL
     GEL SUD BÉNIN
========================================= --}}

<section class="bg-background px-5 py-16 sm:px-8 sm:py-20">

    <div class="relative isolate mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-primary-dark px-7 py-14 text-white shadow-md sm:px-12 sm:py-16 lg:px-16">

        {{-- Image de fond --}}
        <div
            class="absolute inset-0 -z-20 bg-cover bg-center"
            style="background-image: url('{{ asset('images/cta_domaines_background.png') }}');"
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
                Votre prochain pas
            </p>

            <h2 class="mt-5 text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                Votre situation est unique. Votre parcours doit l'être aussi.
            </h2>

            <p class="mt-6 max-w-xl text-base leading-8 text-white/90 sm:text-lg">
                Présentez-nous votre situation et vos objectifs.
                Nous vous aiderons à identifier le parcours correspondant
                à vos besoins.
            </p>

            {{-- Bouton principal --}}
            <a
                href="{{ route('beneficiary.information') }}"
                class="group mt-8 inline-flex items-center justify-center gap-3 rounded-lg bg-primary px-8 py-4 font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark"
            >
                Démarrer mon parcours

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
