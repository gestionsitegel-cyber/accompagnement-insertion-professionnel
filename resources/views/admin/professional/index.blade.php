
@extends('layouts.admin')

@section('title', 'Gestion du Diagnostic Professionnel')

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

        <form action="{{ route('admin.professional.versions.duplicate', $selectedVersion) }}"
              method="POST">
            @csrf

            <button type="submit"
                class="rounded-lg border border-border bg-background px-4 py-2 text-sm font-semibold text-text shadow-sm transition hover:border-primary hover:bg-primary-light hover:text-primary-dark">
                + Dupliquer en Brouillon
            </button>
        </form>
    </div>
</div>


    {{-- Sections & Questions --}}
    @foreach ($selectedVersion?->sections ?? [] as $section)
        <div class="overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
            <div class="border-b border-border bg-background px-5 py-3">
                <h3 class="text-sm font-bold text-text">
                    {{ $section->title }}
                    <span class="text-xs font-normal text-muted">({{ $section->code }})</span>
                </h3>
                <p class="mt-0.5 text-xs text-muted">{{ $section->description }}</p>
            </div>

            <div class="space-y-4 p-4">
                @foreach ($section->questions as $question)
                    <div class="space-y-3 rounded-xl border border-border bg-background p-4">

                        {{-- Formulaire de modification de la question --}}
                        <form action="{{ route('admin.professional.questions.update', $question) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-4">
                                <div class="sm:col-span-3">
                                    <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-bold uppercase text-primary-dark">{{ $question->code }}</span>
                                        <span class="rounded bg-white px-2 py-1 font-mono text-xs text-muted">Type : {{ $question->question_type }}</span>
                                        @if($question->is_required)
                                            <span class="rounded bg-red-100 px-2 py-1 text-xs text-red-700">Obligatoire</span>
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

                            {{-- Affichage des métadonnées conditionnelles si présentes --}}
                            @if($question->metadata)
                                <div class="rounded-lg border border-primary/20 bg-primary-light px-3 py-2 text-xs text-muted">
                                    <span class="font-semibold text-primary-dark">Logique métier / Métadonnées :</span>
                                    <code>{{ json_encode($question->metadata) }}</code>
                                </div>
                            @endif
                        </form>

                        {{-- Options de réponse (si applicable) --}}
                        @if(in_array($question->question_type, ['single_choice', 'multiple_choice']))
                            <div class="border-t border-border pt-3">
                                <h5 class="mb-3 text-xs font-bold uppercase tracking-wider text-muted">
                                    Options de réponse ({{ $question->options->count() }})
                                </h5>

                                <div class="max-h-48 space-y-2 overflow-y-auto pr-2">
                                    @foreach ($question->options as $option)
                                        <div class="flex items-center justify-between gap-3 rounded-lg border border-border bg-white px-3 py-2 text-xs">
                                            <div>
                                                <span class="font-semibold text-text">{{ $option->label }}</span>
                                                <span class="ml-2 font-mono text-muted">[{{ $option->code }}]</span>

                                                @if(isset($option->metadata['department']))
                                                    <span class="ml-2 rounded border border-yellow-200 bg-yellow-50 px-1.5 py-0.5 text-yellow-800">Dept: {{ $option->metadata['department'] }}</span>
                                                @endif

                                                @if(isset($option->metadata['show_cv_upload']))
                                                    <span class="ml-2 rounded border border-green-200 bg-green-50 px-1.5 py-0.5 text-green-800">Action: Upload CV</span>
                                                @endif
                                            </div>

                                            <form action="{{ route('admin.professional.options.destroy', $option) }}" method="POST" onsubmit="return confirm('Supprimer cette option ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-red-600 hover:underline">Supprimer</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Ajout rapide d'option enrichi --}}
                                <form action="{{ route('admin.professional.options.store', $question) }}" method="POST" class="mt-3 flex flex-wrap items-center gap-2">
                                    @csrf
                                    <input type="text" name="code" placeholder="Code unique" required class="w-full rounded-lg border border-border bg-white px-3 py-2 text-xs sm:w-1/4">
                                    <input type="text" name="label" placeholder="Libellé de l'option" required class="min-w-0 flex-1 rounded-lg border border-border bg-white px-3 py-2 text-xs">

                                    {{-- Sélecteur spécifique si la question exige un rattachement de département --}}
                                    @if($question->code === 'PRO_1_7_COMMUNE')
                                        <select name="department_code" required class="rounded-lg border border-border bg-white px-2 py-2 text-xs text-text">
                                            <option value="">-- Choisir Département --</option>
                                            @foreach($departmentOptions as $deptOpt)
                                                <option value="{{ $deptOpt->code }}">{{ $deptOpt->label }}</option>
                                            @endforeach
                                        </select>
                                    @endif

                                    {{-- Case à cocher spécifique pour les déclencheurs conditionnels --}}
                                    @if($question->code === 'PRO_4_3')
                                        <label class="inline-flex items-center gap-1 rounded-lg border border-border bg-white px-2 py-2 text-xs text-muted">
                                            <input type="checkbox" name="show_cv_upload" value="1" class="rounded border-border text-primary focus:ring-primary">
                                            Afficher Upload CV
                                        </label>
                                    @endif

                                    <button type="submit" class="rounded-lg bg-primary-dark px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary">
                                        + Ajouter
                                    </button>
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
