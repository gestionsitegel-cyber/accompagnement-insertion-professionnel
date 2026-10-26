
<footer class="border-t border-border bg-background">
    <div
        class="mx-auto grid max-w-[1180px] gap-8 px-5 py-10
               sm:grid-cols-2 lg:grid-cols-3"
    >
        <div>
            <a
                href="{{ route('home') }}"
                class="text-lg font-extrabold text-text"
            >
                Mon parcours
                <span class="text-primary">professionnel</span>
            </a>

            <p class="mt-3 max-w-sm text-sm leading-6 text-muted">
                Une plateforme d'accompagnement professionnel
                et d'insertion proposée par GEL Sud Bénin.
            </p>
        </div>

        <div>
            <h2 class="font-semibold text-text">
                Navigation
            </h2>

            <ul class="mt-3 space-y-2 text-sm text-muted">
                <li>
                    <a href="{{ route('home') }}"
                       class="hover:text-primary">
                        Accueil
                    </a>
                </li>
                <li>
                    <a href="{{ route('accompagnements') }}"
                       class="hover:text-primary">
                        Nos accompagnements
                    </a>
                </li>
                <li>
                    <a href="{{ route('guide') }}"
                       class="hover:text-primary">
                        Guide du bénéficiaire
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="font-semibold text-text">
                Votre parcours
            </h2>

            <p class="mt-3 text-sm leading-6 text-muted">
                Découvrez les possibilités d'orientation,
                de diagnostic et d'accompagnement adaptées
                à votre situation professionnelle.
            </p>
        </div>
    </div>

    <div class="border-t border-border">
        <div
            class="mx-auto max-w-[1180px] px-5 py-4 text-sm
                   text-muted"
        >
            &copy; {{ date('Y') }} — Plateforme proposée
            par GEL Sud Bénin.
        </div>
    </div>
</footer>
