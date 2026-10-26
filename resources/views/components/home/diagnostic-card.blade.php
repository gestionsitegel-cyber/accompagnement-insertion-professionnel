
@props([
    'title',
    'description',
    'href' => '#',
    'number' => null,
    'label' => 'Découvrir ce diagnostic',
])

<article
    {{ $attributes->class([
        'group flex h-full flex-col rounded-lg border border-border',
        'bg-white p-6 shadow-sm transition duration-300',
        'hover:-translate-y-1 hover:border-primary hover:shadow-md',
    ]) }}
>
    <div class="flex items-center justify-between gap-4">
        <span
            class="inline-flex h-12 w-12 items-center justify-center
                   rounded-md bg-primary-light text-lg font-bold
                   text-primary-dark"
        >
            {{ $number }}
        </span>

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-6 w-6 text-muted transition group-hover:text-primary"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8"
            aria-hidden="true"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M7 17 17 7M7 7h10v10"
            />
        </svg>
    </div>

    <h3 class="mt-6 text-xl font-bold leading-snug text-text">
        {{ $title }}
    </h3>

    <p class="mt-3 flex-1 text-sm leading-7 text-muted">
        {{ $description }}
    </p>

    <div class="mt-6">
        <x-ui.button :href="$href" variant="outline" size="md">
            {{ $label }}
        </x-ui.button>
    </div>
</article>
