
<header
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 20"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-50 w-full border-b border-border bg-white/95 backdrop-blur-md transition-all duration-300"
    :class="scrolled ? 'shadow-lg shadow-primary/10' : 'shadow-sm'"
>
    <nav class="mx-auto flex max-w-[1280px] items-center justify-between px-5 py-3 lg:px-8 lg:py-4">

        {{-- Logo et identité --}}
        <a href="{{ url('/') }}"
           class="group flex shrink-0 items-center gap-3"
           aria-label="GEL Sud Bénin - Accueil">

                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-primary shadow-lg transition duration-300 group-hover:bg-white group-hover:-translate-y-0.5">
                        <span class="text-3xl font-black text-white group-hover:text-primary-dark">G</span>
                    </div>

            <div class="leading-tight">
                <span class="block text-lg font-extrabold tracking-tight text-primary-dark">
                    GEL SUD BENIN
                </span>
                <span class="text-[10px] font-bold uppercase tracking-[2px] text-muted">
                    Bénin · Accompagnement
                </span>
            </div>
        </a>

        {{-- Navigation desktop --}}
        <div class="hidden items-center gap-6 xl:gap-8 lg:flex">

            <a href="{{ url('/') }}"
               class="text-sm font-bold text-primary-dark transition hover:text-primary">
                Accueil
            </a>

            <a href="{{ url('/domaines') }}"
               class="text-sm font-medium text-muted transition hover:text-primary">
                Nos domaines
            </a>

            <a href="{{ url('/demarche') }}"
               class="text-sm font-medium text-muted transition hover:text-primary">
                Notre démarche
            </a>

            <a href="{{ url('/faq') }}"
               class="text-sm font-medium text-muted transition hover:text-primary">
                FAQ
            </a>

            <a href="{{ url('/contact') }}"
               class="text-sm font-medium text-muted transition hover:text-primary">
                Contact
            </a>

        </div>

        {{-- Actions desktop --}}
        <div class="hidden items-center gap-3 lg:flex">

            <a href="{{ url('/reprendre-parcours') }}"
               class="rounded-xl border border-primary/20 px-4 py-3 text-sm font-bold text-primary-dark transition duration-300 hover:border-primary hover:bg-primary-light">
                Déjà inscrit ?
            </a>

            <a href="{{ route('beneficiary.information') }}"
               class="group inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-extrabold text-white shadow-md shadow-primary/20 transition duration-300 hover:-translate-y-0.5 hover:bg-primary-dark hover:shadow-lg">
                Démarrer mon parcours

                <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>

        </div>

        {{-- Bouton mobile --}}
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="public-mobile-menu"
            :aria-label="open ? 'Fermer le menu' : 'Ouvrir le menu'"
            class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-white transition hover:bg-primary-dark lg:hidden"
        >
            <svg x-show="!open"
                 class="h-6 w-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

            <svg x-show="open"
                 x-cloak
                 class="h-6 w-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
            </svg>
        </button>

    </nav>

    {{-- Menu mobile --}}
    <div
        id="public-mobile-menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3"
        class="border-t border-border bg-white px-5 pb-6 pt-4 shadow-xl lg:hidden"
    >

        <div class="mx-auto flex max-w-[1280px] flex-col gap-1">

            <a @click="open = false"
               href="{{ url('/') }}"
               class="rounded-xl bg-primary-light px-4 py-3 font-bold text-primary-dark transition hover:bg-primary/10">
                Accueil
            </a>
<!-- 
            <a @click="open = false"
               href="{{ url('/mission') }}"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-background hover:text-primary">
                Notre mission
            </a> -->

            <a @click="open = false"
               href="{{ url('/domaines') }}"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-background hover:text-primary">
                Nos domaines d'intervention
            </a>

            <a @click="open = false"
               href="{{ url('/demarche') }}"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-background hover:text-primary">
                Notre démarche
            </a>

            <a @click="open = false"
               href="{{ url('/faq') }}"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-background hover:text-primary">
                Questions fréquentes
            </a>

            <a @click="open = false"
               href="{{ url('/contact') }}"
               class="rounded-xl px-4 py-3 text-sm font-medium text-muted transition hover:bg-background hover:text-primary">
                Contact
            </a>

            <div class="mt-3 grid grid-cols-1 gap-3 border-t border-border pt-5 sm:grid-cols-2">

                <a href="{{ url('/reprendre-parcours') }}"
                   class="rounded-xl border border-primary/20 px-4 py-3 text-center text-sm font-bold text-primary-dark transition hover:bg-primary-light">
                    Reprendre mon dossier
                </a>

                <a href="{{ route('beneficiary.information') }}"
                   class="rounded-xl bg-primary px-4 py-3 text-center text-sm font-extrabold text-white transition hover:bg-primary-dark">
                    Démarrer mon parcours
                </a>

            </div>
        </div>
    </div>
</header>
