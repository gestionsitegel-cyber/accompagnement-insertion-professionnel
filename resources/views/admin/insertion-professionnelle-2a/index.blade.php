 @extends('layouts.admin')

@section('title', 'Gestion du questionnaire – Insertion professionnelle 2A')

@section('content')
<div class="space-y-4">

    {{-- EN-TÊTE ET VERSIONING --}}
    <div class="flex flex-col items-start justify-between gap-3 rounded-2xl border border-border bg-white px-5 py-4 shadow-sm md:flex-row md:items-center">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-lg font-bold text-text">
                    {{ $questionnaire->name }}
                </h2>

                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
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

        <div class="flex shrink-0 flex-wrap items-center gap-2">
            @if ($selectedVersion->status === 'draft')
                <form action="{{ route('admin.questionnaire-versions.activate', $selectedVersion) }}"
                      method="POST"
                      onsubmit="return confirm('Voulez-vous vraiment activer cette version ?');">
                    @csrf

                    <button type="submit"
                        class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                        Activer cette version
                    </button>
                </form>
            @elseif ($selectedVersion->status === 'active')
                <span class="rounded-lg bg-green-50 px-4 py-2 text-sm font-semibold text-green-700">
                    Version actuellement active
                </span>
            @endif

            <form action="{{ route('admin.insertion-professionnelle-2a.versions.duplicate', $selectedVersion) }}"
                  method="POST">
                @csrf

                <button type="submit"
                    class="rounded-lg border border-border bg-background px-4 py-2 text-sm font-semibold text-text shadow-sm transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">
                    + Dupliquer en brouillon
                </button>
            </form>
        </div>
    </div>

    {{-- NAVIGATION DES VERSIONS --}}
    @if($versions->count() > 1)
        <div class="rounded-2xl border border-border bg-white p-4 shadow-sm">
            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-muted">
                Versions disponibles
            </h3>

            <div class="flex flex-wrap gap-2">
                @foreach($versions as $version)
                    <a href="{{ route('admin.insertion-professionnelle-2a.index', ['version' => $version->id]) }}"
                       class="rounded-lg border px-3 py-2 text-xs font-semibold transition
                       {{ $selectedVersion->id === $version->id
                            ? 'border-primary bg-primary-light text-primary-dark'
                            : 'border-border bg-white text-text hover:border-primary' }}">
                        v{{ $version->version }} – {{ ucfirst($version->status) }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- RÈGLES D'INTERPRÉTATION --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
        <div class="border-b border-border bg-background px-5 py-3">
            <h3 class="text-sm font-bold text-text">
                Règles d'interprétation des résultats
            </h3>
            <p class="mt-1 text-xs text-muted">
                Score total du questionnaire : 0 à 36 points.
            </p>
        </div>

        <div class="space-y-3 p-4">
            @forelse($selectedVersion->resultRules->sortBy('priority') as $rule)
                <form action="{{ route('admin.insertion-professionnelle-2a.result-rules.update', $rule) }}"
                      method="POST"
                      class="rounded-xl border border-border bg-background p-4">
                    @csrf
                    @method('PUT')

                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase text-primary-dark">
                            {{ $rule->result_code }}
                        </span>

                        <span class="rounded bg-white px-2 py-1 text-xs text-muted">
                            Priorité : {{ $rule->priority }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-muted">
                                Score minimum
                            </label>
                            <input type="number" name="min_score"
                                   value="{{ $rule->min_score }}"
                                   min="0" max="36" step="0.01" required
                                   class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-muted">
                                Score maximum
                            </label>
                            <input type="number" name="max_score"
                                   value="{{ $rule->max_score }}"
                                   min="0" max="36" step="0.01" required
                                   class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-muted">
                                Intitulé du résultat
                            </label>
                            <input type="text" name="result_label"
                                   value="{{ $rule->result_label }}"
                                   required
                                   class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-muted">
                                Description et recommandations
                            </label>
                            <textarea name="description" rows="3"
                                      class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ $rule->description }}</textarea>
                        </div>
                    </div>

                    <div class="mt-3 flex justify-end">
                        <button type="submit"
                                class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark">
                            Enregistrer la règle
                        </button>
                    </div>
                </form>
            @empty
                <p class="text-sm text-muted">
                    Aucune règle d'interprétation enregistrée pour cette version.
                </p>
            @endforelse
        </div>
    </div>

    {{-- SECTIONS ET QUESTIONS --}}
    @foreach ($selectedVersion->sections as $section)
        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">

            <div class="border-b border-border bg-background px-5 py-3">
                <h3 class="text-sm font-bold text-text">
                    {{ $section->title }}
                    <span class="text-xs font-normal text-muted">
                        ({{ $section->code }})
                    </span>
                </h3>

                <p class="mt-0.5 text-xs text-muted">
                    {{ $section->description }}
                </p>
            </div>

            <div class="space-y-4 p-4">

                @foreach ($section->questions as $question)
                    <div class="space-y-3 rounded-xl border border-border bg-background p-4">

                        {{-- MODIFICATION DE LA QUESTION --}}
                        <form action="{{ route('admin.insertion-professionnelle-2a.questions.update', $question) }}"
                              method="POST"
                              class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold uppercase text-primary-dark">
                                    {{ $question->code }}
                                </span>

                                <span class="rounded bg-white px-2 py-1 font-mono text-xs text-muted">
                                    {{ $question->question_type }}
                                </span>

                                @if($question->score_enabled)
                                    <span class="rounded bg-blue-100 px-2 py-1 text-xs text-blue-700">
                                        Question notée
                                    </span>
                                @else
                                    <span class="rounded bg-gray-200 px-2 py-1 text-xs text-gray-700">
                                        Question complémentaire
                                    </span>
                                @endif

                                @if($question->is_required)
                                    <span class="rounded bg-red-100 px-2 py-1 text-xs text-red-700">
                                        Obligatoire
                                    </span>
                                @endif
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-muted">
                                    Intitulé de la question
                                </label>

                                <input type="text" name="label"
                                       value="{{ $question->label }}"
                                       required
                                       class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-muted">
                                    Description / Précision
                                </label>

                                <textarea name="description" rows="2"
                                          class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ $question->description }}</textarea>
                            </div>

                            @if($question->metadata)
                                <div class="rounded-lg border border-primary/20 bg-primary-light px-3 py-2 text-xs text-muted">
                                    <span class="font-semibold text-primary-dark">
                                        Métadonnées :
                                    </span>
                                    <code>{{ json_encode($question->metadata, JSON_UNESCAPED_UNICODE) }}</code>
                                </div>
                            @endif

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                                    Mettre à jour la question
                                </button>
                            </div>
                        </form>

                        {{-- OPTIONS DE RÉPONSE --}}
                        @if(in_array($question->question_type, ['single_choice', 'multiple_choice']))
                            <div class="border-t border-border pt-3">

                                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                    <h5 class="text-xs font-bold uppercase tracking-wider text-muted">
                                        Options de réponse ({{ $question->options->count() }})
                                    </h5>

                                    @if($question->score_enabled)
                                        <span class="rounded bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">
                                            Barème : 0 à 3 points
                                        </span>
                                    @else
                                        <span class="rounded bg-gray-100 px-2 py-1 text-xs text-muted">
                                            Sans notation
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-2">
                                    @foreach($question->options as $option)
                                        <form action="{{ route('admin.insertion-professionnelle-2a.options.update', $option) }}"
                                              method="POST"
                                              class="rounded-lg border border-border bg-white p-3">
                                            @csrf
                                            @method('PUT')

                                            <div class="grid grid-cols-1 items-end gap-2 sm:grid-cols-12">

                                                <div class="sm:col-span-2">
                                                    <label class="mb-1 block text-xs text-muted">
                                                        Code
                                                    </label>
                                                    <input type="text" name="code"
                                                           value="{{ $option->code }}"
                                                           required
                                                           class="w-full rounded-lg border border-border px-2 py-2 text-xs">
                                                </div>

                                                <div class="sm:col-span-6">
                                                    <label class="mb-1 block text-xs text-muted">
                                                        Libellé
                                                    </label>
                                                    <input type="text" name="label"
                                                           value="{{ $option->label }}"
                                                           required
                                                           class="w-full rounded-lg border border-border px-2 py-2 text-xs">
                                                </div>

                                                <div class="sm:col-span-2">
                                                    <label class="mb-1 block text-xs text-muted">
                                                        Note
                                                    </label>

                                                    @if($question->score_enabled)
                                                        <select name="numeric_value" required
                                                                class="w-full rounded-lg border border-border bg-white px-2 py-2 text-xs">
                                                            @for($score = 0; $score <= 3; $score++)
                                                                <option value="{{ $score }}"
                                                                    @selected((float) $option->numeric_value === (float) $score)>
                                                                    {{ $score }} point(s)
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    @else
                                                        <input type="hidden" name="numeric_value" value="">
                                                        <span class="block rounded-lg bg-gray-100 px-2 py-2 text-center text-xs text-muted">
                                                            Non notée
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="flex gap-2 sm:col-span-2">
                                                    <button type="submit"
                                                            class="flex-1 rounded-lg bg-primary px-2 py-2 text-xs font-semibold text-white hover:bg-primary-dark">
                                                        Enregistrer
                                                    </button>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="flex justify-end">
                                            <form action="{{ route('admin.insertion-professionnelle-2a.options.destroy', $option) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Supprimer cette option ?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-xs font-semibold text-red-600 hover:underline">
                                                    Supprimer cette option
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- AJOUT D'OPTION --}}
                                <form action="{{ route('admin.insertion-professionnelle-2a.options.store', $question) }}"
                                      method="POST"
                                      class="mt-4 rounded-lg border border-dashed border-border bg-white p-3">
                                    @csrf

                                    <h6 class="mb-2 text-xs font-bold text-text">
                                        Ajouter une option
                                    </h6>

                                    <div class="flex flex-wrap items-end gap-2">
                                        <div class="w-full sm:w-1/5">
                                            <label class="mb-1 block text-xs text-muted">
                                                Code
                                            </label>
                                            <input type="text" name="code"
                                                   placeholder="Code unique"
                                                   required
                                                   class="w-full rounded-lg border border-border px-2 py-2 text-xs">
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <label class="mb-1 block text-xs text-muted">
                                                Libellé
                                            </label>
                                            <input type="text" name="label"
                                                   placeholder="Libellé de l'option"
                                                   required
                                                   class="w-full rounded-lg border border-border px-2 py-2 text-xs">
                                        </div>

                                        @if($question->score_enabled)
                                            <div class="w-full sm:w-1/5">
                                                <label class="mb-1 block text-xs text-muted">
                                                    Note
                                                </label>
                                                <select name="numeric_value" required
                                                        class="w-full rounded-lg border border-border bg-white px-2 py-2 text-xs">
                                                    <option value="">Choisir</option>
                                                    @for($score = 0; $score <= 3; $score++)
                                                        <option value="{{ $score }}">
                                                            {{ $score }} point(s)
                                                        </option>
                                                    @endfor
                                                </select>
                                            </div>
                                        @else
                                            <input type="hidden" name="numeric_value" value="">
                                        @endif

                                        <button type="submit"
                                                class="rounded-lg bg-primary-dark px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary">
                                            + Ajouter
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

</div>
@endsection