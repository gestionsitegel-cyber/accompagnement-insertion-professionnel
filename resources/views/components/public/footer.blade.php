
<footer id="contact" class="relative isolate overflow-hidden bg-primary-dark text-white">

    {{-- Décorations --}}
    <div class="pointer-events-none absolute -right-32 -top-32 h-80 w-80 rounded-full border-[35px] border-white/5"></div>

    <div class="pointer-events-none absolute -bottom-40 -left-20 h-80 w-80 rounded-full border-[35px] border-primary/15"></div>

    <div class="pointer-events-none absolute left-1/2 top-0 h-px w-3/4 -translate-x-1/2 bg-gradient-to-r from-transparent via-primary-light/40 to-transparent"></div>

    <div class="relative mx-auto max-w-[1280px] px-5 pb-8 pt-16 lg:px-8 lg:pt-20">

        {{-- Contenu principal --}}
        <div class="grid gap-12 border-b border-white/15 pb-12 md:grid-cols-2 lg:grid-cols-12">

            {{-- Identité et présentation --}}
            <div class="md:col-span-2 lg:col-span-5">

                <a href="{{ url('/') }}"
                   class="group mb-6 inline-flex items-center gap-3"
                   aria-label="GEL Sud Bénin - Accueil">

                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-primary shadow-lg transition duration-300 group-hover:bg-white group-hover:-translate-y-0.5">
                        <span class="text-3xl font-black text-white group-hover:text-primary-dark">G</span>
                    </div>

                    <div class="leading-tight">
                        <span class="block text-xl font-extrabold tracking-tight">
                            GEL SUD BENIN
                        </span>

                        <span class="text-[10px] font-bold uppercase tracking-[2px] text-white/60">
                            Bénin · Accompagnement
                        </span>
                    </div>

                </a>

                <p class="max-w-md text-sm leading-7 text-white/70">
                    Une plateforme dédiée à l'orientation professionnelle,
                    à l'entrepreneuriat et au développement des entreprises.
                    Comprendre les besoins, révéler les potentiels et construire
                    des parcours d'accompagnement adaptés.
                </p>


            </div>

            {{-- Navigation --}}
            <div class="lg:col-span-2">

                <h3 class="mb-6 text-sm font-extrabold uppercase tracking-wider text-primary-light">
                    Navigation
                </h3>

                <ul class="space-y-4 text-sm text-white/70">

                    <li>
                        <a href="{{ url('/') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Accueil
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#mission') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Notre mission
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#domaines') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Nos domaines
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#demarche') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Notre démarche
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#faq') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            FAQ
                        </a>
                    </li>

                </ul>
            </div>

            {{-- Parcours --}}
            <div class="lg:col-span-2">

                <h3 class="mb-6 text-sm font-extrabold uppercase tracking-wider text-primary-light">
                    Nos parcours
                </h3>

                <ul class="space-y-4 text-sm text-white/70">

                    <li>
                        <a href="{{ url('/#insertion') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Insertion professionnelle
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#entrepreneuriat') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Entrepreneuriat
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#entreprises') }}"
                           class="inline-block transition duration-300 hover:translate-x-1 hover:text-primary-light">
                            Développement des entreprises
                        </a>
                    </li>

                </ul>
            </div>

            {{-- Contact et action --}}
            <div class="lg:col-span-3">

                <h3 class="mb-6 text-sm font-extrabold uppercase tracking-wider text-primary-light">
                    Restons en contact
                </h3>

                <p class="mb-6 text-sm leading-7 text-white/70">
                    Une question sur votre parcours ou notre dispositif ?
                    Notre équipe est à votre écoute.
                </p>

                <a href="{{ route('beneficiary.information') }}"
                   class="group inline-flex items-center gap-3 rounded-xl bg-primary px-5 py-4 text-sm font-extrabold text-white shadow-lg shadow-primary/10 transition duration-300 hover:-translate-y-1 hover:bg-white hover:text-primary-dark hover:shadow-xl">

                    Commencer mon parcours

                    <span class="transition-transform duration-300 group-hover:translate-x-1">
                        →
                    </span>

                </a>

            </div>

        </div>

        {{-- Bandeau inférieur --}}
        <div class="flex flex-col items-center justify-between gap-6 pt-8 text-center md:flex-row md:text-left">

            <p class="text-xs text-white/50">
                © {{ date('Y') }} GEL Sud Bénin. Tous droits réservés.
            </p>

            <div class="flex flex-wrap justify-center gap-x-6 gap-y-3 text-xs text-white/60">

                <a href="{{ url('/mentions-legales') }}"
                   class="transition duration-300 hover:text-primary-light">
                    Mentions légales
                </a>

                <a href="{{ url('/confidentialite') }}"
                   class="transition duration-300 hover:text-primary-light">
                    Confidentialité
                </a>

                <a href="{{ url('/#contact') }}"
                   class="transition duration-300 hover:text-primary-light">
                    Contact
                </a>

            </div>

            <span class="text-xs font-semibold text-primary-light">
                Bénin · Ensemble vers de nouvelles opportunités.
            </span>

        </div>

    </div>
</footer>
