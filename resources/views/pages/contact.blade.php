
@extends('layouts.public')

@section('title', 'Contact | GEL Sud Bénin')

@section('content')


{{-- =========================================
     1. HERO — CONTACT
     CONTENU VISIBLE DÈS LE CHARGEMENT
========================================= --}}

<section class="relative isolate flex min-h-[min(680px,100svh)] items-center overflow-hidden bg-primary-dark py-10 text-white sm:min-h-[min(720px,100svh)] sm:py-12 lg:min-h-[min(760px,100svh)]">

    {{-- IMAGE DE FOND --}}
    <div class="absolute inset-0 -z-20">
        <img
            src="{{ asset('images/contact-hero.png') }}"
            alt=""
            aria-hidden="true"
            fetchpriority="high"
            class="h-full w-full object-cover object-center"
        >
    </div>

    {{-- VOILE BLEU --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#003B58]/95 via-[#005477]/85 to-[#003B58]/65"></div>

    {{-- EFFET VISUEL --}}
    <div class="pointer-events-none absolute -right-24 -top-32 -z-10 h-96 w-96 rounded-full bg-primary/20 blur-3xl"></div>

    {{-- CONTENU --}}
    <div class="mx-auto w-full max-w-7xl px-5 sm:px-8">

        <div class="mx-auto max-w-4xl text-center">

            {{-- SURTITRE --}}
            <p class="text-xs font-black uppercase tracking-[0.2em] text-sky-200 sm:text-sm">
                Contactez-nous
            </p>

            {{-- TITRE --}}
            <h1 class="mt-4 text-3xl font-extrabold leading-[1.12] tracking-tight sm:mt-5 sm:text-5xl lg:text-6xl">
                Parlons de votre projet.
                <span class="mt-2 block text-sky-200">
                    Nous sommes à votre écoute.
                </span>
            </h1>

            {{-- DESCRIPTION --}}
            <p class="mx-auto mt-5 max-w-3xl text-sm leading-7 text-white/90 sm:mt-6 sm:text-lg sm:leading-8">
                Une question sur nos services, votre orientation professionnelle,
                votre projet entrepreneurial ou votre accompagnement ?
                L'équipe GEL Sud Bénin est à votre disposition.
            </p>

            {{-- BOUTONS --}}
            <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:mt-8 sm:flex-row sm:gap-4">

                <a
                    href="#formulaire-contact"
                    class="inline-flex min-h-12 w-full max-w-xs items-center justify-center gap-3 rounded-xl bg-white px-6 py-3 font-bold text-primary-dark shadow-lg transition-colors duration-200 hover:bg-sky-50 sm:min-h-14 sm:w-auto sm:px-7"
                >
                    Envoyer un message
                    <span aria-hidden="true">↓</span>
                </a>

                <a
                    href="{{ route('beneficiary.information') }}"
                    class="inline-flex min-h-12 w-full max-w-xs items-center justify-center gap-3 rounded-xl border border-white/40 bg-white/10 px-6 py-3 font-bold text-white backdrop-blur-sm transition-colors duration-200 hover:bg-white/20 sm:min-h-14 sm:w-auto sm:px-7"
                >
                    Démarrer mon parcours
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     2. INTRODUCTION — CONTACT
========================================= --}}

<section class="bg-white py-16 sm:py-20">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="mx-auto max-w-3xl text-center">

            <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                Restons en contact
            </p>

            <h2 class="mt-4 text-3xl font-black leading-tight text-text sm:text-4xl">
                Comment pouvons-nous vous aider ?
            </h2>

            <p class="mt-5 leading-8 text-muted">
                Que vous soyez un particulier, un porteur de projet
                ou un entrepreneur, nous sommes disponibles pour
                répondre à vos préoccupations et vous orienter.
            </p>

        </div>

    </div>

</section>


{{-- =========================================
     3. INFORMATIONS + FORMULAIRE
========================================= --}}

<section id="formulaire-contact"
         class="scroll-mt-24 bg-background py-16 sm:py-24">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">

            {{-- INFORMATIONS DE CONTACT --}}

            <div>

                <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                    Nos coordonnées
                </p>

                <h2 class="mt-4 text-3xl font-black leading-tight text-text sm:text-4xl">
                    Prenons le temps d'échanger.
                </h2>

                <p class="mt-5 leading-8 text-muted">
                    Vous souhaitez obtenir des renseignements,
                    en savoir davantage sur nos activités ou être
                    orienté vers un accompagnement ?
                    Retrouvez ici les différents moyens de nous contacter.
                </p>


                {{-- CONTACT : TÉLÉPHONE --}}

                <div class="mt-9 flex gap-5 rounded-2xl border border-border bg-white p-6 shadow-sm">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">

                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                                     19.79 19.79 0 0 1-8.63-3.07
                                     19.5 19.5 0 0 1-6-6
                                     19.79 19.79 0 0 1-3.07-8.67
                                     A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2
                                     1.72c.12.96.36 1.9.7 2.79
                                     a2 2 0 0 1-.45 2.11L8.09 9.91
                                     a16 16 0 0 0 6 6l1.27-1.27
                                     a2 2 0 0 1 2.11-.45
                                     c.89.34 1.83.58 2.79.7
                                     A2 2 0 0 1 22 16.92z"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-extrabold text-text">
                            Téléphone / WhatsApp
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Échangez directement avec notre équipe
                            pour obtenir des informations.
                        </p>

                        @if(config('contact.phone'))
                            <a href="tel:{{ config('contact.phone') }}"
                               class="mt-3 inline-block font-bold text-primary-dark hover:text-primary">
                                {{ config('contact.phone') }}
                            </a>
                        @else
                            <p class="mt-3 text-sm font-semibold text-muted">
                                Coordonnée à renseigner
                            </p>
                        @endif
                    </div>

                </div>


                {{-- CONTACT : EMAIL --}}

                <div class="mt-4 flex gap-5 rounded-2xl border border-border bg-white p-6 shadow-sm">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">

                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-extrabold text-text">
                            Adresse e-mail
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Envoyez-nous vos questions et demandes
                            d'informations.
                        </p>

                        @if(config('contact.email'))
                            <a href="mailto:{{ config('contact.email') }}"
                               class="mt-3 inline-block break-all font-bold text-primary-dark hover:text-primary">
                                {{ config('contact.email') }}
                            </a>
                        @else
                            <p class="mt-3 text-sm font-semibold text-muted">
                                Adresse à renseigner
                            </p>
                        @endif
                    </div>

                </div>


                {{-- CONTACT : LOCALISATION --}}

                <div class="mt-4 flex gap-5 rounded-2xl border border-border bg-white p-6 shadow-sm">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-dark">

                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10
                                     a8 8 0 1 1 16 0z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-extrabold text-text">
                            Notre localisation
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-muted">
                            Retrouvez les informations relatives
                            à notre implantation et à nos activités.
                        </p>

                        @if(config('contact.address'))
                            <p class="mt-3 text-sm font-semibold text-muted">
                                {{ config('contact.address') }}
                            </p>
                        @else
                            <p class="mt-3 text-sm font-semibold text-muted">
                                Adresse à renseigner
                            </p>
                        @endif
                    </div>

                </div>

            </div>


            {{-- FORMULAIRE DE CONTACT --}}

            <div class="rounded-3xl border border-border bg-white p-6 shadow-sm sm:p-9">

                <div class="mb-8">

                    <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                        Écrivez-nous
                    </p>

                    <h2 class="mt-3 text-2xl font-black text-text sm:text-3xl">
                        Envoyez-nous un message
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-muted">
                        Remplissez le formulaire ci-dessous.
                        Notre équipe pourra prendre connaissance
                        de votre demande.
                    </p>

                </div>


                {{-- MESSAGE DE SUCCÈS --}}

                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </div>
                @endif


                {{-- ERREURS DE VALIDATION --}}

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-bold">
                            Certains champs nécessitent une correction.
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <form action="{{ route('contact.send') }}"
                      method="POST"
                      class="space-y-6">

                    @csrf

                    {{-- NOM ET PRÉNOMS --}}

                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-text">
                            Nom et prénoms <span class="text-primary">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            placeholder="Votre nom et prénoms"
                            class="w-full rounded-xl border border-border bg-background px-4 py-3.5 text-sm text-text outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10"
                        >
                    </div>


                    {{-- EMAIL ET TÉLÉPHONE --}}

                    <div class="grid gap-6 sm:grid-cols-2">

                        <div>
                            <label for="email" class="mb-2 block text-sm font-bold text-text">
                                Adresse e-mail <span class="text-primary">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="exemple@email.com"
                                class="w-full rounded-xl border border-border bg-background px-4 py-3.5 text-sm text-text outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10"
                            >
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block text-sm font-bold text-text">
                                Téléphone
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                autocomplete="tel"
                                placeholder="+229 XX XX XX XX"
                                class="w-full rounded-xl border border-border bg-background px-4 py-3.5 text-sm text-text outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10"
                            >
                        </div>

                    </div>


                    {{-- OBJET --}}

                    <div>

                        <label for="subject" class="mb-2 block text-sm font-bold text-text">
                            Objet de votre demande <span class="text-primary">*</span>
                        </label>

                        <select
                            id="subject"
                            name="subject"
                            required
                            class="w-full rounded-xl border border-border bg-background px-4 py-3.5 text-sm text-text outline-none transition focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10">

                            <option value="">Sélectionnez un objet</option>

                            <option value="Informations générales" @selected(old('subject') === 'Informations générales')>
                                Informations générales
                            </option>

                            <option value="Orientation professionnelle" @selected(old('subject') === 'Orientation professionnelle')>
                                Orientation professionnelle
                            </option>

                            <option value="Projet entrepreneurial" @selected(old('subject') === 'Projet entrepreneurial')>
                                Projet entrepreneurial
                            </option>

                            <option value="Accompagnement d'entreprise" @selected(old('subject') === "Accompagnement d'entreprise")>
                                Accompagnement d'entreprise
                            </option>

                            <option value="Problème technique" @selected(old('subject') === 'Problème technique')>
                                Problème technique
                            </option>

                            <option value="Autre demande" @selected(old('subject') === 'Autre demande')>
                                Autre demande
                            </option>

                        </select>

                    </div>


                    {{-- MESSAGE --}}

                    <div>

                        <label for="message" class="mb-2 block text-sm font-bold text-text">
                            Votre message <span class="text-primary">*</span>
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            required
                            placeholder="Décrivez votre demande ou posez votre question..."
                            class="w-full resize-y rounded-xl border border-border bg-background px-4 py-3.5 text-sm leading-7 text-text outline-none transition placeholder:text-muted/70 focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10"
                        >{{ old('message') }}</textarea>

                    </div>


                    {{-- CONFIDENTIALITÉ --}}

                    <p class="text-xs leading-6 text-muted">
                        Les informations communiquées dans ce formulaire
                        seront utilisées pour traiter votre demande
                        et vous apporter une réponse.
                    </p>


                    {{-- BOUTON ENVOYER --}}

                    <button
                        type="submit"
                        class="inline-flex min-h-14 w-full items-center justify-center gap-3 rounded-xl bg-primary px-7 py-4 font-bold text-white shadow-sm transition duration-300 hover:-translate-y-1 hover:bg-primary-dark sm:w-auto">

                        Envoyer mon message

                        <span aria-hidden="true">→</span>

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


{{-- =========================================
     4. APPEL À L'ACTION
========================================= --}}

<section class="bg-white py-20 sm:py-24">

    <div class="mx-auto max-w-7xl px-6 sm:px-8">

        <div class="relative isolate overflow-hidden rounded-3xl bg-primary-dark px-7 py-14 text-center text-white shadow-md sm:px-14 sm:py-16">

            {{-- DÉCORATION --}}

            <div class="absolute -right-24 -top-32 -z-10 h-80 w-80 rounded-full bg-primary/30 blur-3xl"></div>

            <div class="absolute -bottom-40 -left-20 -z-10 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>


            <p class="text-sm font-black uppercase tracking-[0.2em] text-sky-200">
                Votre avenir commence ici
            </p>

            <h2 class="mx-auto mt-5 max-w-3xl text-3xl font-black leading-tight sm:text-4xl">
                Prêt à donner une nouvelle dimension à votre projet ?
            </h2>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-white/85">
                Faites le premier pas avec GEL Sud Bénin.
                Identifiez vos besoins, découvrez votre profil
                et avancez vers un accompagnement adapté.
            </p>

            <a href="{{ route('beneficiary.information') }}"
               class="mt-9 inline-flex min-h-14 items-center justify-center gap-3 rounded-xl bg-white px-8 py-4 font-bold text-primary-dark shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-sky-50">

                Démarrer mon parcours

                <span aria-hidden="true">→</span>

            </a>

        </div>

    </div>

</section>

@endsection
