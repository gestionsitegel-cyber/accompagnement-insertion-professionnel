
@extends('layouts.public')

@section('title', 'Nos accompagnements | Mon parcours professionnel')

@section('content')
<section class="mx-auto max-w-[1180px] px-5 py-16 sm:py-20">
    <div class="max-w-3xl">
        <p class="font-semibold text-primary">Un accompagnement adapté</p>

        <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-text">
            Nos accompagnements
        </h1>

        <p class="mt-5 text-lg leading-8 text-muted">
            Découvrez les possibilités d'accompagnement professionnel,
            d'insertion et de développement entrepreneurial proposées
            selon votre situation et les résultats de votre parcours.
        </p>

        <a
            href="{{ route('home') }}#diagnostics"
            class="mt-8 inline-flex items-center justify-center
                   rounded-lg bg-primary px-6 py-3 font-semibold
                   text-white transition hover:bg-primary-dark"
        >
            Découvrir les diagnostics
        </a>
    </div>
</section>
@endsection
