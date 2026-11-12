@extends('layouts.admin')

@section('title', 'Gestion du Primo-Diagnostic')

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
            <form action="{{ route('admin.primo.versions.duplicate', $activeVersion) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-semibold rounded-lg shadow-sm transition">
                    + Dupliquer en Brouillon
                </button>
            </form>
        </div>
    </div>

    {{-- Section dédiée aux Règles de Résultats & Scoring (Spécificité Primo) --}}
    <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-6 shadow-sm space-y-4">
        <div>
            <h3 class="text-base font-bold text-indigo-900">Règles d’interprétation des scores (Résultats)</h3>
            <p class="text-xs text-indigo-700 mt-0.5">Configuration des tranches de scores (min / max) et des messages d'évaluation restitués au bénéficiaire.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($activeVersion->resultRules as $rule)
                <div class="bg-white border border-indigo-200 rounded-xl p-4 shadow-sm space-y-3">
                    <form action="{{ route('admin.primo.rules.update', $rule) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold uppercase bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded">
                                Code : {{ $rule->result_code }}
                            </span>
                            <div class="flex items-center gap-1 text-xs text-gray-600">
                                Score : 
                                <input type="number" name="min_score" value="{{ $rule->min_score }}" class="w-16 rounded border border-gray-300 px-2 py-1 text-center font-bold text-xs" required>
                                à
                                <input type="number" name="max_score" value="{{ $rule->max_score }}" class="w-16 rounded border border-gray-300 px-2 py-1 text-center font-bold text-xs" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Libellé du résultat</label>
                            <input type="text" name="result_label" value="{{ $rule->result_label }}" required class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Message d'interprétation</label>
                            <textarea name="description" rows="3" required class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">{{ $rule->description }}</textarea>
                        </div>

                        <div class="flex justify-between items-center pt-2">
                            <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">Mettre à jour la règle</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sections & Questions --}}
    @foreach ($activeVersion->sections as $section)
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-base font-bold text-gray-900">{{ $section->title }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ $section->description }}</p>
            </div>

            <div class="p-6 space-y-6">
                @foreach ($section->questions as $question)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 space-y-4">
                        
                        {{-- Formulaire de modification de la question --}}
                        <form action="{{ route('admin.primo.questions.update', $question) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-4 gap-3 items-end">
                                <div class="col-span-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold uppercase text-indigo-600">{{ $question->code }}</span>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">Scoring actif (Barème 1-4)</span>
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

                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Description / Explication de la question</label>
                                <textarea name="description" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">{{ $question->description }}</textarea>
                            </div>
                        </form>

                        {{-- Aperçu des options de notation (1: Pas du tout, 2: Un peu, etc.) --}}
                        <div class="border-t border-gray-200 pt-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Échelle de notation standardisée (1 à 4)</span>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($question->options as $option)
                                    <span class="inline-flex items-center bg-white border border-gray-200 px-3 py-1 rounded-lg text-xs font-medium text-gray-700 shadow-sm">
                                        <strong class="text-indigo-600 mr-1.5">({{ $option->numeric_value }})</strong> {{ $option->label }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

</div>
@endsection