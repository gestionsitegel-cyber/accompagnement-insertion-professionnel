@extends('layouts.admin')

@section('title', 'Gestion du Questionnaire d’Orientation')

@section('content')
<div class="space-y-6">

    {{-- En-tête avec gestion des versions (Point 2) --}}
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

        <div class="flex items-center gap-2">
            <form action="{{ route('admin.orientation.versions.duplicate', $activeVersion) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-semibold rounded-lg shadow-sm transition">
                    + Nouvelle version (Brouillon)
                </button>
            </form>
        </div>
    </div>

    {{-- Ajout d'une Section (Point 3) --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="text-sm font-bold text-gray-900 mb-3">Ajouter une nouvelle section</h3>
        <form action="{{ route('admin.orientation.sections.store', $activeVersion) }}" method="POST" class="grid gap-3 sm:grid-cols-3">
            @csrf
            <input type="text" name="code" placeholder="Code (ex: situation_pro)" required class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <input type="text" name="title" placeholder="Titre de la section" required class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <input type="text" name="description" placeholder="Description courte (optionnel)" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <div class="sm:col-span-3 text-right">
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg">Ajouter la section</button>
            </div>
        </form>
    </div>

    {{-- Liste des Sections & Questions --}}
    @foreach ($activeVersion->sections as $section)
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex justify-between items-center">
                <div>
                    <h3 class="text-base font-bold text-gray-900">{{ $section->title }} <span class="text-xs font-normal text-gray-500">({{ $section->code }})</span></h3>
                    <p class="text-xs text-gray-500">{{ $section->description }}</p>
                </div>
            </div>

            <div class="p-6 space-y-6">
                @foreach ($section->questions as $question)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs font-bold uppercase text-indigo-600">Question {{ $question->sort_order }} • {{ $question->code }}</span>
                                <h4 class="text-base font-semibold text-gray-900 mt-0.5">{{ $question->label }}</h4>
                                <span class="inline-block mt-1 text-xs text-gray-500 bg-gray-200 px-2 py-0.5 rounded">Type: {{ $question->question_type }}</span>
                            </div>
                        </div>

                        {{-- Options de réponse --}}
                        <div class="border-t border-gray-200 pt-4">
                            <h5 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Options de réponse</h5>
                            <div class="space-y-2">
                                @foreach ($question->options as $option)
                                    <div class="flex items-center justify-between bg-white border border-gray-200 px-3 py-2 rounded-lg text-sm">
                                        <div>
                                            <span class="font-medium text-gray-900">{{ $option->label }}</span>
                                            <code class="ml-2 text-xs text-gray-400">[{{ $option->code }}]</code>
                                        </div>
                                        <form action="{{ route('admin.orientation.options.destroy', $option) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 font-semibold hover:underline">Supprimer</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Formulaire d'ajout d'option --}}
                            <form action="{{ route('admin.orientation.options.store', $question) }}" method="POST" class="mt-3 flex gap-2">
                                @csrf
                                <input type="text" name="code" placeholder="Code option" required class="w-1/3 rounded-lg border border-gray-300 px-3 py-1.5 text-xs">
                                <input type="text" name="label" placeholder="Libellé de l'option" required class="flex-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs">
                                <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-semibold rounded-lg">+ Option</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                {{-- Formulaire d'ajout de Question dans cette section --}}
                <div class="rounded-xl border border-dashed border-gray-300 p-4 bg-white">
                    <h5 class="text-xs font-bold text-gray-700 uppercase mb-3">+ Ajouter une question à {{ $section->title }}</h5>
                    <form action="{{ route('admin.orientation.questions.store', $section) }}" method="POST" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @csrf
                        <input type="text" name="code" placeholder="Code (ex: ORI_NEW_Q1)" required class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs">
                        <input type="text" name="label" placeholder="Libellé de la question" required class="sm:col-span-2 rounded-lg border border-gray-300 px-3 py-1.5 text-xs">
                        <select name="question_type" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs">
                            <option value="single_choice">Choix unique (single_choice)</option>
                            <option value="multiple_choice">Choix multiple (multiple_choice)</option>
                            <option value="text">Texte libre (text)</option>
                        </select>
                        <div class="sm:col-span-4 text-right">
                            <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">Ajouter la question</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection