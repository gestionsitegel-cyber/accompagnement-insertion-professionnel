
@extends('layouts.admin')

@section('title', 'Gestion du Questionnaire d’Orientation')

@section('content')
<div class="space-y-4">

    {{-- En-tête avec gestion des versions --}}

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

        <form action="{{ route('admin.orientation.versions.duplicate', $selectedVersion) }}"
              method="POST">
            @csrf

            <button type="submit"
                class="rounded-lg border border-border bg-background px-4 py-2 text-sm font-semibold text-text shadow-sm transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">
                + Nouvelle version (Brouillon)
            </button>
        </form>
    </div>
</div>


    {{-- Ajout d'une Section --}}
    <div class="rounded-2xl border border-border bg-white p-4 shadow-sm">
        <h3 class="mb-3 text-sm font-bold text-text">Ajouter une nouvelle section</h3>

        <form action="{{ route('admin.orientation.sections.store', $activeVersion) }}" method="POST" class="grid gap-3 sm:grid-cols-3">
            @csrf
            <input type="text" name="code" placeholder="Code (ex: situation_pro)" required class="rounded-lg border border-border px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
            <input type="text" name="title" placeholder="Titre de la section" required class="rounded-lg border border-border px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">
            <input type="text" name="description" placeholder="Description courte (optionnel)" class="rounded-lg border border-border px-3 py-2 text-sm text-text focus:border-primary focus:ring-1 focus:ring-primary">

            <div class="text-right sm:col-span-3">
                <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-dark">
                    Ajouter la section
                </button>
            </div>
        </form>
    </div>

    {{-- Liste des Sections & Questions --}}
    @foreach ($selectedVersion?->sections ?? [] as $section)
        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-border bg-background px-5 py-3">
                <div>
                    <h3 class="text-sm font-bold text-text">
                        {{ $section->title }}
                        <span class="text-xs font-normal text-muted">({{ $section->code }})</span>
                    </h3>
                    <p class="mt-0.5 text-xs text-muted">{{ $section->description }}</p>
                </div>
            </div>

            <div class="space-y-4 p-4">
                @foreach ($section->questions as $question)
                    <div class="space-y-3 rounded-xl border border-border bg-background p-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-xs font-bold uppercase text-primary-dark">Question {{ $question->sort_order }} • {{ $question->code }}</span>
                                <h4 class="mt-1 text-sm font-semibold text-text">{{ $question->label }}</h4>
                                <span class="mt-1 inline-block rounded bg-white px-2 py-1 text-xs text-muted">Type: {{ $question->question_type }}</span>
                            </div>
                        </div>

                        {{-- Options de réponse --}}
                        <div class="border-t border-border pt-3">
                            <h5 class="mb-2 text-xs font-bold uppercase tracking-wider text-muted">Options de réponse</h5>
                            <div class="space-y-2">
                                @foreach ($question->options as $option)
                                    <div class="flex items-center justify-between gap-3 rounded-lg border border-border bg-white px-3 py-2 text-sm">
                                        <div>
                                            <span class="font-medium text-text">{{ $option->label }}</span>
                                            <code class="ml-2 text-xs text-muted">[{{ $option->code }}]</code>
                                        </div>
                                        <form action="{{ route('admin.orientation.options.destroy', $option) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Supprimer</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Formulaire d'ajout d'option --}}
                            <form action="{{ route('admin.orientation.options.store', $question) }}" method="POST" class="mt-3 flex flex-wrap gap-2">
                                @csrf
                                <input type="text" name="code" placeholder="Code option" required class="w-full rounded-lg border border-border px-3 py-2 text-xs sm:w-1/3">
                                <input type="text" name="label" placeholder="Libellé de l'option" required class="min-w-0 flex-1 rounded-lg border border-border px-3 py-2 text-xs">
                                <button type="submit" class="rounded-lg bg-primary-dark px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary">
                                    + Option
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                {{-- Formulaire d'ajout de Question dans cette section --}}
                <div class="rounded-xl border border-dashed border-primary/40 bg-white p-4">
                    <h5 class="mb-3 text-xs font-bold uppercase text-primary-dark">+ Ajouter une question à {{ $section->title }}</h5>

                    <form action="{{ route('admin.orientation.questions.store', $section) }}" method="POST" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @csrf
                        <input type="text" name="code" placeholder="Code (ex: ORI_NEW_Q1)" required class="rounded-lg border border-border px-3 py-2 text-xs">
                        <input type="text" name="label" placeholder="Libellé de la question" required class="rounded-lg border border-border px-3 py-2 text-xs sm:col-span-2">
                        <select name="question_type" class="rounded-lg border border-border bg-white px-3 py-2 text-xs text-text">
                            <option value="single_choice">Choix unique (single_choice)</option>
                            <option value="multiple_choice">Choix multiple (multiple_choice)</option>
                            <option value="text">Texte libre (text)</option>
                        </select>

                        <div class="text-right sm:col-span-4">
                            <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-xs font-semibold text-white transition hover:bg-primary-dark">
                                Ajouter la question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection
