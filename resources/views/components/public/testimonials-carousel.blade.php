
@if($testimonials->isNotEmpty())

<section
    class="overflow-hidden bg-white py-20 sm:py-24"
    x-data="{
        track: null,
        timer: null,

        start() {
            this.track = this.$refs.track;
            this.timer = setInterval(() => this.next(), 5000);
        },

        next() {
            if (!this.track) return;

            const maxScroll = this.track.scrollWidth - this.track.clientWidth;

            if (this.track.scrollLeft >= maxScroll - 10) {
                this.track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                this.track.scrollBy({
                    left: this.track.clientWidth * 0.85,
                    behavior: 'smooth'
                });
            }
        },

        previous() {
            if (!this.track) return;

            this.track.scrollBy({
                left: -this.track.clientWidth * 0.85,
                behavior: 'smooth'
            });
        },

        pause() {
            clearInterval(this.timer);
        },

        resume() {
            clearInterval(this.timer);
            this.timer = setInterval(() => this.next(), 5000);
        }
    }"
    x-init="start()"
    @mouseenter="pause()"
    @mouseleave="resume()"
    @focusin="pause()"
    @focusout="resume()"
>
    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        {{-- En-tête --}}
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">

            <div class="max-w-2xl">
                <p class="text-sm font-black uppercase tracking-[0.2em] text-primary">
                    Ils nous font confiance
                </p>

                <div class="mt-4 h-1.5 w-16 rounded-full bg-primary"></div>

                <h2 class="mt-5 text-3xl font-black text-text sm:text-4xl">
                    Leurs expériences, leurs parcours.
                </h2>

                <p class="mt-4 leading-7 text-muted">
                    Découvrez les expériences partagées par les bénéficiaires
                    accompagnés par GEL Sud Bénin.
                </p>
            </div>

            {{-- Navigation --}}
            <div class="flex shrink-0 items-center gap-3">

                <button
                    type="button"
                    @click="previous()"
                    aria-label="Témoignages précédents"
                    class="flex h-11 w-11 items-center justify-center rounded-full border border-border text-primary-dark transition hover:border-primary hover:bg-primary hover:text-white"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                </button>

                <button
                    type="button"
                    @click="next()"
                    aria-label="Témoignages suivants"
                    class="flex h-11 w-11 items-center justify-center rounded-full border border-border text-primary-dark transition hover:border-primary hover:bg-primary hover:text-white"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </button>

            </div>
        </div>

        {{-- Témoignages --}}
        <div
            x-ref="track"
            class="mt-12 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-5"
            style="scrollbar-width: none;"
        >

            @foreach($testimonials as $testimonial)

                <article
                    class="flex w-[85%] shrink-0 snap-start flex-col rounded-3xl border border-border bg-background p-7 shadow-sm sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]"
                >

                    {{-- Étoiles --}}
                    @if($testimonial->rating)
                        <div class="flex gap-1 text-lg text-primary"
                             aria-label="Note : {{ $testimonial->rating }} sur 5">

                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $testimonial->rating ? '' : 'text-gray-300' }}">
                                    ★
                                </span>
                            @endfor

                        </div>
                    @endif

                    {{-- Commentaire --}}
                    <div class="mt-5 flex-1">
                        <span class="text-4xl font-black leading-none text-primary/30">
                            “
                        </span>

                        <p class="text-sm leading-7 text-text">
                            {{ \Illuminate\Support\Str::limit($testimonial->comment, 350) }}
                        </p>
                    </div>

                    {{-- Auteur --}}
                    <div class="mt-7 border-t border-border pt-5">
                        <p class="font-bold text-text">
                            {{ $testimonial->display_name ?: 'Bénéficiaire anonyme' }}
                        </p>

                        <p class="mt-1 text-xs text-muted">
                            Témoignage publié le
                            {{ $testimonial->published_at?->translatedFormat('d F Y') }}
                        </p>
                    </div>

                </article>

            @endforeach

        </div>

        {{-- Lien vers tous les témoignages --}}
        <div class="mt-8 text-center">
            <a
                href="{{ route('public.testimonials.index') }}"
                class="inline-flex items-center gap-2 font-bold text-primary-dark transition hover:gap-4 hover:text-primary"
            >
                Découvrir tous les témoignages
                <span aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>

@endif
