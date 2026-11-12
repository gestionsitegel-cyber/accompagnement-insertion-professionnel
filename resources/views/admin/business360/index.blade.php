@extends('layouts.admin')

@section('title', 'Gestion du Diagnostic 360°')

@section('content')
<div class="space-y-6">

    {{-- En-tête & Versioning --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-bold text-gray-900">{{ $questionnaire->name }}</h2>
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $activeVersion->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    v{{ $activeVersion->version }} ({{ ucfirst($activeVersion->status) }})
                </span>
            </div>
            <p class="mt-1 text-sm text-gray-600">{{ $questionnaire->description }}</p>
        </div>

        <div>
            <form action="{{ route('admin.business360.versions.duplicate', $activeVersion) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-semibold rounded-lg shadow-sm transition">
                    + Dupliquer en Brouillon
                </button>
            </form>
        </div>
    </div>

    {{-- Règles d'interprétation du Score Global (Spécificité 360°) --}}
    <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-6 shadow-sm space-y-4">
        <div>
            <h3 class="text-base font-bold text-indigo-900">Règles d’interprétation du Score Global (business_360_global)</h3>
            <p class="text-xs text-indigo-700 mt-0.5">Seuils de pourcentage et messages de restitution selon la performance globale de l'entreprise.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($activeVersion->resultRules as $rule)
                <div class="bg-white border border-indigo-200 rounded-xl p-4 shadow-sm space-y-3">
                    <form action="{{ route('admin.business360.rules.update', $rule) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold uppercase bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded">
                                {{ $rule->result_code }}
                            </span>
                            <div class="flex items-center gap-1 text-xs text-gray-600">
                                <input type="number" step="0.0001" name="min_score" value="{{ $rule->min_score }}" class="w-20 rounded border border-gray-300 px-2 py-1 text-center font-bold text-xs" required>
                                à
                                <input type="number" step="0.0001" name="max_score" value="{{ $rule->max_score }}" class="w-20 rounded border border-gray-300 px-2 py-1 text-center font-bold text-xs" required>
                                %
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Libellé du niveau</label>
                            <input type="text" name="result_label" value="{{ $rule->result_label }}" required class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Description / Recommandation</label>
                            <textarea name="description" rows="2" required class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">{{ $rule->description }}</textarea>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sections, Questions d'Évaluation & Ouvertes --}}
    @foreach ($activeVersion->sections as $section)
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-base font-bold text-gray-900">{{ $section->title }} <span class="text-xs font-normal text-gray-500">({{ $section->code }})</span></h3>
            </div>

            <div class="p-6 space-y-6">
                @foreach ($section->questions as $question)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 space-y-4">
                        
                        {{-- Formulaire de modification de la question --}}
                        <form action="{{ route('admin.business360.questions.update', $question) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-4 gap-3 items-end">
                                <div class="col-span-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold uppercase text-indigo-600">{{ $question->code }}</span>
                                        <span class="text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded font-mono">Type : {{ $question->question_type }}</span>
                                        @if($question->score_enabled)
                                            <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">Noté (Likert 1-5)</span>
                                        @endif
                                    </div>
                                    <input type="text" name="label" value="{{ $question->label }}" required
                                           class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                        Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Aperçu de l'échelle de notation ou des options disponibles --}}
                        @if($question->options->count() > 0)
                            <div class="border-t border-gray-200 pt-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Options / Échelle de réponse</span>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach ($question->options as $option)
                                        <span class="inline-flex items-center bg-white border border-gray-200 px-3 py-1 rounded-lg text-xs font-medium text-gray-700 shadow-sm">
                                            @if($option->numeric_value)
                                                <strong class="text-indigo-600 mr-1.5">({{ $option->numeric_value }})</strong>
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