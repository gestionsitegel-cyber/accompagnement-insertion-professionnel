
@extends('layouts.admin')

@section('title', 'Gestion du questionnaire 2B – Porteur de projet')

@section('content')

<div class="space-y-5">

    {{-- EN-TÊTE ET GESTION DES VERSIONS --}}
    <div class="rounded-2xl border border-border bg-white px-5 py-4 shadow-sm">

        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">

                    <h2 class="text-lg font-bold text-text">
                        {{ $questionnaire->name }}
                    </h2>

                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        {{ $selectedVersion->status === 'active'
                            ? 'bg-green-100 text-green-800'
                            : ($selectedVersion->status === 'draft'
                                ? 'bg-yellow-100 text-yellow-800'
                                : 'bg-gray-100 text-gray-700') }}">
                        v{{ $selectedVersion->version }}
                        ({{ ucfirst($selectedVersion->status) }})
                    </span>

                </div>

                <p class="mt-1 text-sm text-muted">
                    {{ $questionnaire->description }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">

                @if ($selectedVersion->status === 'draft')

                    <form action="{{ route('admin.questionnaire-versions.activate', $selectedVersion) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment activer cette version ?');">

                        @csrf

                        <button type="submit"
                            class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-dark">
                            Activer cette version
                        </button>

                    </form>

                @elseif ($selectedVersion->status === 'active')

                    <span class="rounded-lg bg-primary-light px-4 py-2 text-sm font-semibold text-primary-dark">
                        Version actuellement active
                    </span>

                @endif

                <form action="{{ route('admin.porteur-projet-2b.versions.duplicate', $selectedVersion) }}"
                      method="POST">

                    @csrf

                    <button type="submit"
                        class="rounded-lg border border-border bg-background px-4 py-2 text-sm font-semibold text-text transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">
                        + Dupliquer en brouillon
                    </button>

                </form>

            </div>
        </div>

        {{-- SÉLECTION DES VERSIONS --}}
        @if ($versions->count() > 1)

            <div class="mt-4 border-t border-border pt-3">

                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted">
                    Historique des versions
                </p>

                <div class="flex flex-wrap gap-2">

                    @foreach ($versions as $version)

                        <a href="{{ route('admin.porteur-projet-2b.index', ['version' => $version->id]) }}"
                           class="rounded-lg border px-3 py-2 text-xs font-semibold transition
                               {{ $selectedVersion->id === $version->id
                                   ? 'border-primary bg-primary-light text-primary-dark'
                                   : 'border-border bg-white text-muted hover:border-primary' }}">

                            Version {{ $version->version }}
                            · {{ ucfirst($version->status) }}

                        </a>

                    @endforeach

                </div>
            </div>

        @endif

    </div>


    {{-- RÈGLES D'INTERPRÉTATION --}}
    <div class="space-y-4 rounded-2xl border border-primary/20 bg-primary-light/40 p-4">

        <div>
            <h3 class="text-sm font-bold text-primary-dark">
                Règles d'interprétation des résultats
            </h3>

            <p class="mt-1 text-xs text-muted">
                Configuration des tranches de scores et des messages affichés au bénéficiaire.
                Le score total du questionnaire est de 36 points.
            </p>
        </div>

        <div class="grid gap-3 lg:grid-cols-2">

            @forelse ($selectedVersion->resultRules as $rule)

                <div class="rounded-xl border border-border bg-white p-4 shadow-sm">

                    <form action="{{ route('admin.porteur-projet-2b.result-rules.update', $rule) }}"
                          method="POST"
                          class="space-y-3">

                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap items-center justify-between gap-2">

                            <span class="rounded-md bg-primary-light px-2 py-1 text-xs font-bold text-primary-dark">
                                {{ $rule->result_code }}
                            </span>

                            <div class="flex items-center gap-2 text-xs text-muted">

                                <span>Score :</span>

                                <input type="number"
                                       name="min_score"
                                       min="0"
                                       max="36"
                                       value="{{ $rule->min_score }}"
                                       required
                                       class="w-16 rounded-lg border border-border px-2 py-1 text-center text-xs font-bold text-text">

                                <span>à</span>

                                <input type="number"
                                       name="max_score"
                                       min="0"
                                       max="36"
                                       value="{{ $rule->max_score }}"
                                       required
                                       class="w-16 rounded-lg border border-border px-2 py-1 text-center text-xs font-bold text-text">

                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-muted">
                                Libellé du résultat
                            </label>

                            <input type="text"
                                   name="result_label"
                                   value="{{ $rule->result_label }}"
                                   required
                                   class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-muted">
                                Message d'interprétation
                            </label>

                            <textarea name="description"
                                      rows="4"
                                      required
                                      class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ $rule->description }}</textarea>
                        </div>

                        <button type="submit"
                                class="rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark">
                            Mettre à jour la règle
                        </button>

                    </form>

                </div>

            @empty

                <p class="text-sm text-muted">
                    Aucune règle de résultat n'est enregistrée pour cette version.
                </p>

            @endforelse

        </div>
    </div>


    {{-- SECTIONS ET QUESTIONS --}}
    @foreach ($selectedVersion->sections as $section)

        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

            <div class="border-b border-border bg-background px-5 py-4">

                <div class="flex flex-wrap items-center justify-between gap-2">

                    <h3 class="text-sm font-bold text-text">
                        {{ $section->title }}
                    </h3>

                    <span class="text-xs text-muted">
                        {{ $section->questions->count() }} question(s)
                    </span>

                </div>

                @if ($section->description)
                    <p class="mt-1 text-xs text-muted">
                        {{ $section->description }}
                    </p>
                @endif

            </div>

            <div class="space-y-4 p-4">

                @foreach ($section->questions as $question)

                    <div class="space-y-4 rounded-xl border border-border bg-background p-4">

                        {{-- INFORMATIONS DE LA QUESTION --}}
                        <form action="{{ route('admin.porteur-projet-2b.questions.update', $question) }}"
                              method="POST"
                              class="space-y-3">

                            @csrf
                            @method('PUT')

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="text-xs font-bold uppercase text-primary-dark">
                                    {{ $question->code }}
                                </span>

                                @if ($question->score_enabled)

                                    <span class="rounded-full bg-primary-light px-2 py-1 text-xs font-semibold text-primary-dark">
                                        Question notée · 0 à 3
                                    </span>

                                @else

                                    <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">
                                        Question complémentaire · Non notée
                                    </span>

                                @endif

                                <span class="text-xs text-muted">
                                    {{ $question->question_type === 'multiple_choice'
                                        ? 'Choix multiples'
                                        : 'Choix unique' }}
                                </span>

                            </div>

                            <div class="grid gap-3 md:grid-cols-[1fr_auto] md:items-end">

                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-muted">
                                        Intitulé de la question
                                    </label>

                                    <input type="text"
                                           name="label"
                                           value="{{ $question->label }}"
                                           required
                                           class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>

                                <button type="submit"
                                        class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark">
                                    Mettre à jour
                                </button>

                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-muted">
                                    Description / Explication
                                </label>

                                <textarea name="description"
                                          rows="2"
                                          class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ $question->description }}</textarea>
                            </div>

                        </form>


                        {{-- OPTIONS DE RÉPONSE --}}
                        <div class="border-t border-border pt-3">

                            <h4 class="mb-3 text-xs font-bold uppercase tracking-wide text-muted">
                                Options de réponse
                            </h4>

                            <div class="space-y-2">

                                @foreach ($question->options as $option)

                                    <div class="rounded-lg border border-border bg-white p-3">

                                        <form action="{{ route('admin.porteur-projet-2b.options.update', $option) }}"
                                              method="POST"
                                              class="grid gap-2 md:grid-cols-[1fr_90px_auto] md:items-end">

                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-muted">
                                                    Libellé
                                                </label>

                                                <input type="text"
                                                       name="label"
                                                       value="{{ $option->label }}"
                                                       required
                                                       class="w-full rounded-lg border border-border px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-muted">
                                                    Note
                                                </label>

                                                @if ($question->score_enabled)

                                                    <input type="number"
                                                           name="numeric_value"
                                                           min="0"
                                                           max="3"
                                                           value="{{ $option->numeric_value }}"
                                                           required
                                                           class="w-full rounded-lg border border-border px-3 py-2 text-center text-sm font-semibold text-text">

                                                @else

                                                    <input type="text"
                                                           value="Non notée"
                                                           disabled
                                                           class="w-full rounded-lg border border-border bg-gray-50 px-3 py-2 text-center text-xs text-muted">

                                                @endif
                                            </div>

                                            <button type="submit"
                                                    class="rounded-lg border border-primary px-3 py-2 text-xs font-semibold text-primary transition hover:bg-primary-light">
                                                Enregistrer
                                            </button>

                                        </form>

                                        @if ($question->score_enabled)
                                            <p class="mt-1 text-xs text-muted">
                                                Code : {{ $option->code }}
                                            </p>
                                        @endif

                                        <form action="{{ route('admin.porteur-projet-2b.options.destroy', $option) }}"
                                              method="POST"
                                              class="mt-2"
                                              onsubmit="return confirm('Supprimer cette option ?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-xs font-medium text-red-600 hover:text-red-800">
                                                Supprimer cette option
                                            </button>

                                        </form>

                                    </div>

                                @endforeach

                            </div>


                            {{-- AJOUT D'UNE OPTION --}}
                            <details class="mt-3 rounded-lg border border-dashed border-border bg-white p-3">

                                <summary class="cursor-pointer text-xs font-semibold text-primary-dark">
                                    + Ajouter une option de réponse
                                </summary>

                                <form action="{{ route('admin.porteur-projet-2b.options.store', $question) }}"
                                      method="POST"
                                      class="mt-3 grid gap-3 md:grid-cols-3">

                                    @csrf

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-muted">
                                            Code
                                        </label>

                                        <input type="text"
                                               name="code"
                                               required
                                               placeholder="ex : option_1"
                                               class="w-full rounded-lg border border-border px-3 py-2 text-sm">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-muted">
                                            Libellé
                                        </label>

                                        <input type="text"
                                               name="label"
                                               required
                                               class="w-full rounded-lg border border-border px-3 py-2 text-sm">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-muted">
                                            Valeur numérique
                                        </label>

                                        @if ($question->score_enabled)

                                            <input type="number"
                                                   name="numeric_value"
                                                   min="0"
                                                   max="3"
                                                   required
                                                   class="w-full rounded-lg border border-border px-3 py-2 text-sm">

                                        @else

                                            <input type="number"
                                                   name="numeric_value"
                                                   value=""
                                                   disabled
                                                   placeholder="Non notée"
                                                   class="w-full rounded-lg border border-border bg-gray-50 px-3 py-2 text-sm">

                                        @endif
                                    </div>

                                    <div class="md:col-span-3">
                                        <button type="submit"
                                                class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white hover:bg-primary-dark">
                                            Ajouter l'option
                                        </button>
                                    </div>

                                </form>

                            </details>

                        </div>

                    </div>

                @endforeach

            </div>
        </div>

    @endforeach

</div>

@endsection
