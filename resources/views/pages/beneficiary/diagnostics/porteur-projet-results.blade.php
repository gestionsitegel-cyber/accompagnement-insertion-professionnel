@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8FBFD] py-10">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-[#E5EDF2] bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6 text-center">
                <p class="text-sm font-semibold uppercase tracking-wide text-[#008EC4]">Résultat détaillé</p>
                <h1 class="mt-2 text-2xl font-bold text-[#17212B]">Diagnostic – Porteur de projet</h1>
                <p class="mt-2 text-sm text-[#64748B]">
                    Votre diagnostic est terminé et votre dossier a été transmis à l’administration.
                </p>
            </div>

            <div class="rounded-xl bg-[#EAF8FD] p-6 text-center">
                <p class="text-sm font-medium text-[#64748B]">Score obtenu</p>
                <p class="mt-2 text-4xl font-bold tabular-nums text-[#008EC4]">
                    {{ number_format((float) $result->score, 0, ',', ' ') }}<span class="text-xl"> / 36</span>
                </p>
                @if($percentage !== null)
                    <p class="mt-1 text-sm text-[#64748B]">{{ number_format((float) $percentage, 1, ',', ' ') }} %</p>
                @endif
            </div>

            <div class="mt-7">
                <h2 class="text-xl font-bold text-[#17212B]">{{ $result->result_label }}</h2>
                <p class="mt-3 leading-7 text-[#64748B]">{{ $result->recommendation }}</p>
            </div>

            <div class="mt-8 rounded-xl border border-[#E5EDF2] p-5">
                <h3 class="font-semibold text-[#17212B]">Suite de votre parcours</h3>
                <p class="mt-2 text-sm leading-6 text-[#64748B]">
                    Votre dossier est maintenant dans le circuit de traitement administratif.
                    Depuis votre espace de suivi, vous pourrez consulter son état ainsi que les actions
                    d’accompagnement et les prochains rendez-vous associés à votre dossier.
                </p>
            </div>

            <div class="mt-8 flex justify-center">
                <a href="{{ route('beneficiary.tracking') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-[#00A8E8] px-5 py-3 font-semibold text-white transition hover:bg-[#008EC4]">
                    Accéder à mon espace de suivi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
