
<header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 10"
    @scroll.window="scrolled = window.scrollY > 10"
    @keydown.escape.window="open = false"
    class="fixed inset-x-0 top-0 z-50 border-b border-border bg-white/95 backdrop-blur-md transition-all duration-300"
    :class="scrolled ? 'shadow-md' : 'shadow-none'"
>
    <div
        class="mx-auto flex w-full max-w-[1440px] items-center justify-between gap-3 px-4 transition-all duration-300 sm:px-5 lg:px-6"
        :class="scrolled ? 'py-3' : 'py-4'"
    >
        {{-- Logo --}}
        <a
            href="{{ route('home') }}"
            class="shrink-0 text-base font-extrabold tracking-tight text-text sm:text-lg xl:text-xl"
            aria-label="Mon parcours professionnel - Accueil"
        >
            Mon parcours
            <span class="text-primary">professionnel</span>
        </a>

        {{-- Bouton menu mobile et tablette --}}
        <button
            type="button"
            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-border p-2 text-text transition hover:bg-primary-light lg:hidden"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="public-navigation"
            :aria-label="open ? 'Fermer le menu' : 'Ouvrir le menu'"
        >
            <svg
                x-show="!open"
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
                aria-hidden="true"
            >
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            <svg
                x-cloak
                x-show="open"
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
                aria-hidden="true"
            >
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Navigation --}}
        <nav
            id="public-navigation"
            class="absolute left-0 right-0 top-full max-h-[calc(100vh-4rem)] flex-col gap-1 overflow-y-auto border-b border-border bg-white p-4 shadow-lg sm:p-5 lg:static lg:flex lg:max-h-none lg:flex-row lg:items-center lg:gap-2 lg:overflow-visible lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none xl:gap-3"
            :class="open ? 'flex' : 'hidden lg:flex'"
            @click.outside="open = false"
            aria-label="Navigation principale"
        >
            <a
                href="{{ route('home') }}"
                class="whitespace-nowrap rounded-md px-2 py-2 text-sm font-medium text-text transition hover:bg-primary-light hover:text-primary lg:px-1.5 xl:px-2"
                @click="open = false"
            >
                Accueil
            </a>

            <a
                href="{{ route('accompagnements') }}"
                class="whitespace-nowrap rounded-md px-2 py-2 text-sm font-medium text-text transition hover:bg-primary-light hover:text-primary lg:px-1.5 xl:px-2"
                @click="open = false"
            >
                Nos accompagnements
            </a>

            <a
                href="{{ route('home') }}#diagnostics"
                class="whitespace-nowrap rounded-md px-2 py-2 text-sm font-medium text-text transition hover:bg-primary-light hover:text-primary lg:px-1.5 xl:px-2"
                @click="open = false"
            >
                Nos diagnostics
            </a>

            <a
                href="{{ route('guide') }}"
                class="whitespace-nowrap rounded-md px-2 py-2 text-sm font-medium text-text transition hover:bg-primary-light hover:text-primary lg:px-1.5 xl:px-2"
                @click="open = false"
            >
                Guide du bénéficiaire
            </a>

            <a
                href="{{ route('home') }}#faq"
                class="whitespace-nowrap rounded-md px-2 py-2 text-sm font-medium text-text transition hover:bg-primary-light hover:text-primary lg:px-1.5 xl:px-2"
                @click="open = false"
            >
                FAQ
            </a>

            <a
                href="{{ route('home') }}#contact"
                class="whitespace-nowrap rounded-md px-2 py-2 text-sm font-medium text-text transition hover:bg-primary-light hover:text-primary lg:px-1.5 xl:px-2"
                @click="open = false"
            >
                Contact
            </a>

            {{-- Bouton principal --}}
            <a
                href="{{ route('beneficiary.information') }}"
                class="mt-2 inline-flex w-full items-center justify-center whitespace-nowrap rounded-lg bg-primary px-4 py-3 text-sm font-semibold text-white transition duration-300 hover:bg-primary-dark lg:mt-0 lg:ml-1 lg:w-auto lg:px-3 lg:py-2 xl:ml-2 xl:px-4"
                @click="open = false"
            >
                Commencer mon parcours
            </a>
        </nav>
    </div>
</header>

