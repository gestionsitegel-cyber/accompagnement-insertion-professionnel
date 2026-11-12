@extends('layouts.admin')

@section('title', 'Gestion du Diagnostic Professionnel')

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
            <form action="{{ route('admin.professional.versions.duplicate', $activeVersion) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-semibold rounded-lg shadow-sm transition">
                    + Dupliquer en Brouillon
                </button>
            </form>
        </div>
    </div>

    {{-- Sections & Questions --}}
    @foreach ($activeVersion->sections as $section)
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h3 class="text-base font-bold text-gray-900">{{ $section->title }} <span class="text-xs font-normal text-gray-500">({{ $section->code }})</span></h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ $section->description }}</p>
            </div>

            <div class="p-6 space-y-6">
                @foreach ($section->questions as $question)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 space-y-4">
                        
                        {{-- Formulaire de modification de la question --}}
                        <form action="{{ route('admin.professional.questions.update', $question) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-4 gap-3 items-end">
                                <div class="col-span-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold uppercase text-indigo-600">{{ $question->code }}</span>
                                        <span class="text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded font-mono">Type : {{ $question->question_type }}</span>
                                        @if($question->is_required)
                                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Obligatoire</span>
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
                            
                            {{-- Affichage des métadonnées conditionnelles si présentes --}}
                            @if($question->metadata)
                                <div class="text-xs text-gray-500 bg-blue-50 border border-blue-100 p-2 rounded-lg">
                                    <span class="font-semibold text-blue-800">Logique métier / Métadonnées :</span> 
                                    <code>{{ json_encode($question->metadata) }}</code>
                                </div>
                            @endif
                        </form>

                        {{-- Options de réponse (si applicable) --}}
                        @if(in_array($question->question_type, ['single_choice', 'multiple_choice']))
                            <div class="border-t border-gray-200 pt-4">
                                <h5 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">
                                    Options de réponse ({{ $question->options->count() }})
                                </h5>
                                <div class="space-y-2 max-h-48 overflow-y-auto pr-2">
                                    @foreach ($question->options as $option)
                                        <div class="flex items-center justify-between bg-white border border-gray-200 px-3 py-2 rounded-lg text-xs">
                                            <div>
                                                <span class="font-semibold text-gray-900">{{ $option->label }}</span>
                                                <span class="ml-2 text-gray-400 font-mono">[{{ $option->code }}]</span>
                                                @if(isset($option->metadata['department']))
                                                    <span class="ml-2 bg-yellow-50 text-yellow-800 px-1.5 py-0.5 rounded border border-yellow-200">Dept: {{ $option->metadata['department'] }}</span>
                                                @endif
                                                @if(isset($option->metadata['show_cv_upload']))
                                                    <span class="ml-2 bg-green-50 text-green-800 px-1.5 py-0.5 rounded border border-green-200">Action: Upload CV</span>
                                                @endif
                                            </div>
                                            <form action="{{ route('admin.professional.options.destroy', $option) }}" method="POST" onsubmit="return confirm('Supprimer cette option ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 font-semibold hover:underline">Supprimer</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Ajout rapide d'option enrichi --}}
                                <form action="{{ route('admin.professional.options.store', $question) }}" method="POST" class="mt-3 flex flex-wrap gap-2 items-center">
                                    @csrf
                                    <input type="text" name="code" placeholder="Code unique" required class="w-1/4 rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">
                                    <input type="text" name="label" placeholder="Libellé de l'option" required class="flex-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs bg-white">

                                    {{-- Sélecteur spécifique si la question exige un rattachement de département (Communes) --}}
                                    @if($question->code === 'PRO_1_7_COMMUNE')
                                        <select name="department_code" required class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs bg-white">
                                            <option value="">-- Choisir Département --</option>
                                            @foreach($departmentOptions as $deptOpt)
                                                <option value="{{ $deptOpt->code }}">{{ $deptOpt->label }}</option>
                                            @endforeach
                                        </select>
                                    @endif

                                    {{-- Case à cocher spécifique pour les déclencheurs conditionnels (ex: Upload CV) --}}
                                    @if($question->code === 'PRO_4_3')
                                        <label class="inline-flex items-center text-xs text-gray-600 gap-1 bg-white px-2 py-1.5 border border-gray-300 rounded-lg">
                                            <input type="checkbox" name="show_cv_upload" value="1" class="rounded border-gray-300 text-indigo-600">
                                            Afficher Upload CV
                                        </label>
                                    @endif

                                    <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-semibold rounded-lg">+ Ajouter</button>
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