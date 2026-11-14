
@extends('layouts.admin')

@section('title', 'Gestion du Diagnostic 360°')

@section('content')
<div class="space-y-4">

    {{-- En-tête & Versioning --}}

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

        <form action="{{ route('admin.business360.versions.duplicate', $selectedVersion) }}"
              method="POST">
            @csrf

            <button type="submit"
                class="rounded-lg border border-border bg-background px-4 py-2 text-sm font-semibold text-text shadow-sm transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">
                + Dupliquer en Brouillon
            </button>
        </form>
    </div>
</div>


    {{-- Règles d'interprétation du Score Global --}}
    <div class="space-y-3 rounded-2xl border border-primary/20 bg-primary-light/50 p-4 shadow-sm">
        <div>
            <h3 class="text-sm font-bold text-primary-dark">Règles d’interprétation du Score Global (business_360_global)</h3>
            <p class="mt-0.5 text-xs text-muted">Seuils de pourcentage et messages de restitution selon la performance globale de l'entreprise.</p>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
           @foreach ($selectedVersion?->resultRules ?? [] as $rule)
                <div class="space-y-3 rounded-xl border border-border bg-white p-4 shadow-sm">
                    <form action="{{ route('admin.business360.rules.update', $rule) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded bg-primary-light px-2 py-1 text-xs font-bold uppercase text-primary-dark">
                                {{ $rule->result_code }}
                            </span>
                            <div class="flex items-center gap-1 text-xs text-muted">
                                <input type="number" step="0.0001" name="min_score" value="{{ $rule->min_score }}" class="w-20 rounded-lg border border-border px-2 py-1 text-center text-xs font-bold text-text" required>
                                à
                                <input type="number" step="0.0001" name="max_score" value="{{ $rule->max_score }}" class="w-20 rounded-lg border border-border px-2 py-1 text-center text-xs font-bold text-text" required>
                                %
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-muted">Libellé du niveau</label>
                            <input type="text" name="result_label" value="{{ $rule->result_label }}" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-muted">Description / Recommandation</label>
                            <textarea name="description" rows="2" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs text-text focus:border-primary focus:ring-1 focus:ring-primary">{{ $rule->description }}</textarea>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sections, Questions d'Évaluation & Ouvertes --}}
    @foreach ($selectedVersion?->sections ?? [] as $section)
        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
            <div class="border-b border-border bg-background px-5 py-3">
                <h3 class="text-sm font-bold text-text">
                    {{ $section->title }}
                    <span class="text-xs font-normal text-muted">({{ $section->code }})</span>
                </h3>
            </div>

            <div class="space-y-4 p-4">
                @foreach ($section->questions as $question)
                    <div class="space-y-3 rounded-xl border border-border bg-background p-4">

                        {{-- Formulaire de modification de la question --}}
                        <form action="{{ route('admin.business360.questions.update', $question) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-4">
                                <div class="sm:col-span-3">
                                    <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-bold uppercase text-primary-dark">{{ $question->code }}</span>
                                        <span class="rounded bg-background px-2 py-1 font-mono text-xs text-muted">Type : {{ $question->question_type }}</span>
                                        @if($question->score_enabled)
                                            <span class="rounded bg-green-100 px-2 py-1 text-xs text-green-800">Noté (Likert 1-5)</span>
                                        @endif
                                    </div>
                                    <input type="text" name="label" value="{{ $question->label }}" required
                                           class="w-full rounded-lg border border-border bg-white px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
                                </div>
                                <div>
                                    <button type="submit" class="w-full rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-dark">
                                        Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Aperçu de l'échelle de notation ou des options disponibles --}}
                        @if($question->options->count() > 0)
                            <div class="border-t border-border pt-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-muted">Options / Échelle de réponse</span>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach ($question->options as $option)
                                        <span class="inline-flex items-center rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-medium text-text shadow-sm">
                                            @if($option->numeric_value)
                                                <strong class="mr-1.5 text-primary-dark">({{ $option->numeric_value }})</strong>
                                            @endif
                                            {{ $option->label }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

</div>
@endsection
