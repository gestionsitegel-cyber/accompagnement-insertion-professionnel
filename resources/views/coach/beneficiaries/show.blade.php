@extends('layouts.coach')

@section('title', 'Dossier 360° - ' . $beneficiary->last_name . ' ' . $beneficiary->first_name)

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <a href="{{ route('coach.beneficiaries.index') }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900 flex items-center gap-1">
            &larr; Retour à mes bénéficiaires
        </a>
        <span class="text-xs text-gray-500 font-mono">Ref : {{ $beneficiary->reference ?? 'Aucun' }}</span>
    </div>

    {{-- Informations Personnelles & Entreprise --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-gray-900">Identité du Bénéficiaire</h3>
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div><span class="text-gray-400 block">Nom & Prénoms</span><strong>{{ $beneficiary->last_name }} {{ $beneficiary->first_name }}</strong></div>
                <div><span class="text-gray-400 block">Téléphone</span><strong>{{ $beneficiary->phone }}</strong></div>
                <div><span class="text-gray-400 block">Email</span><strong>{{ $beneficiary->email ?? 'Aucun' }}</strong></div>
                <div><span class="text-gray-400 block">Ville / Commune</span><strong>{{ $beneficiary->city ?? 'Aucun' }}</strong></div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-gray-900">Entreprise / Projet Associé</h3>
            @if($beneficiary->entreprise)
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 block">Nom de l'entreprise</span>
                        <strong>{{ $beneficiary->entreprise->name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Forme juridique & Année</span>
                        <strong>{{ $beneficiary->entreprise->legal_form ?? 'Aucun' }} ({{ $beneficiary->entreprise->creation_year ?? 'Aucun' }})</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Secteur / Activité principale</span>
                        <strong>{{ $beneficiary->entreprise->main_sector ?? 'Aucun' }} - {{ $beneficiary->entreprise->main_activity ?? 'Aucun' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">RCCM / IFU</span>
                        <strong>{{ $beneficiary->entreprise->rccm ?? 'Aucun' }} / {{ $beneficiary->entreprise->ifu ?? 'Aucun' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Responsable & Contact</span>
                        <strong>{{ $beneficiary->entreprise->responsible_name ?? 'Aucun' }} ({{ $beneficiary->entreprise->phone ?? 'Aucun' }})</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Localisation</span>
                        <strong>{{ $beneficiary->entreprise->commune ?? 'Aucun' }} - {{ $beneficiary->entreprise->department ?? 'Aucun' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Employés / Femmes / Jeunes</span>
                        <strong>{{ $beneficiary->entreprise->employee_count ?? 0 }} ({{ $beneficiary->entreprise->women_count ?? 0 }}F / {{ $beneficiary->entreprise->young_count ?? 0 }}J)</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block">Chiffre d'affaires annuel</span>
                        <strong>{{ $beneficiary->entreprise->annual_revenue ? number_format($beneficiary->entreprise->annual_revenue, 0, ',', ' ') . ' FCFA' : 'Aucun' }}</strong>
                    </div>
                </div>
            @else
                <p class="text-xs text-gray-500">Aucune entreprise rattachée pour le moment.</p>
            @endif
        </div>
    </div>

{{-- SECTION COMPLÈTE : DOCUMENTS & CONSULTATION DÉTAILLÉE DES DIAGNOSTICS --}}
<div class="space-y-6">

    {{-- 1. DOCUMENTS FOURNIS PAR LE BÉNÉFICIAIRE --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900">Documents & Pièces Justificatives</h3>
                <p class="text-xs text-gray-500">Liste des fichiers et justificatifs téléversés par le bénéficiaire ou l'équipe.</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                {{ $beneficiary->documents->count() }} document(s)
            </span>
        </div>

        <div class="space-y-2">
            @forelse($beneficiary->documents as $document)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs transition hover:border-indigo-200">
                    <div class="space-y-1">
                        <span class="inline-block px-2 py-0.5 rounded bg-indigo-100 text-indigo-700 font-bold text-[10px] uppercase">
                            {{ ucfirst(str_replace('_', ' ', $document->document_type)) }}
                        </span>
                        <h5 class="font-bold text-gray-900 text-sm">{{ $document->original_name }}</h5>
                        @if($document->description)
                            <p class="text-gray-600 italic text-xs">{{ $document->description }}</p>
                        @endif
                        <span class="text-[10px] text-gray-400 block">
                            Ajouté le {{ $document->created_at?->format('d/m/Y à H:i') }}
                            @if($document->relationLoaded('uploader') && $document->uploader)
                                par {{ $document->uploader->name }}
                            @endif
                        </span>
                    </div>
                    <div>
                        <a href="{{ Storage::url($document->file_path) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-sm transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Télécharger / Voir
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <p class="text-xs text-gray-500 italic">Aucun document téléversé pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- 2. CONSULTATION DÉTAILLÉE DES DIAGNOSTICS, RÉPONSES & SCORES --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-6">
        <div>
            <h3 class="text-base font-bold text-gray-900">Diagnostics, Réponses & Résultats Détaillés</h3>
            <p class="text-xs text-gray-500">Consultation exhaustive des questionnaires soumis et des réponses fournies par le bénéficiaire.</p>
        </div>

        <div class="space-y-6">
            @forelse($beneficiary->journeys as $journey)
                <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-6 space-y-4">
                    
                    {{-- En-tête du parcours --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-indigo-100 pb-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-100 px-2.5 py-1 rounded-full">
                                Type : {{ $journey->journey_type }}
                            </span>
                            <h4 class="text-lg font-bold text-gray-900 mt-2">
                                {{ $journey->title ?? ($journey->questionnaireVersion?->questionnaire?->name ?? 'Parcours de Diagnostic') }}
                            </h4>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Version : {{ $journey->questionnaireVersion?->version ?? '1.0' }} | 
                                Statut : <strong class="text-gray-700">{{ ucfirst($journey->status) }}</strong>
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            @if($journey->administrativeDossier)
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                                    Dossier : {{ ucfirst($journey->administrativeDossier->status) }}
                                </span>
                            @endif
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-indigo-700 shadow-sm border border-indigo-100">
                                Mis à jour le {{ $journey->updated_at?->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>

                    {{-- Étapes du parcours --}}
                    @if($journey->relationLoaded('steps') && $journey->steps->isNotEmpty())
                        <div class="space-y-2">
                            <h5 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Étapes du parcours</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                @foreach ($journey->steps as $step)
                                    <div class="flex items-center justify-between rounded-lg bg-white p-2.5 border border-gray-200 text-xs">
                                        <span class="font-medium text-gray-800">{{ $step->code }}</span>
                                        <span class="font-semibold {{ $step->status === 'completed' ? 'text-green-600' : ($step->status === 'active' ? 'text-indigo-600' : 'text-gray-400') }}">
                                            {{ ucfirst($step->status) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Résultats / Scores globaux (Règles d'interprétation) --}}
                    @if($journey->relationLoaded('results') && $journey->results->isNotEmpty())
                        <div class="rounded-xl bg-white p-4 border border-indigo-100 space-y-2">
                            <h5 class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Résultats & Scores Évalués</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($journey->results as $result)
                                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-100 text-xs space-y-1">
                                        <div class="flex justify-between items-center">
                                            <span class="font-bold text-gray-900">{{ $result->resultRule?->result_label ?? 'Score global' }}</span>
                                            <span class="px-2 py-0.5 rounded font-bold bg-indigo-100 text-indigo-800">
                                                Score : {{ $result->score ?? 'Aucun' }}
                                            </span>
                                        </div>
                                        @if($result->resultRule?->description)
                                            <p class="text-gray-600 text-[11px] leading-relaxed">{{ $result->resultRule->description }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- DÉTAIL DES RÉPONSES DU QUESTIONNAIRE (VIA LA SESSION) --}}
                    @if($journey->questionnaireVersion?->sections)
                        <div class="space-y-4 pt-4 border-t border-indigo-100">
                            <h5 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Détail des réponses aux questionnaires</h5>

                            <div class="space-y-3">
                                @foreach($journey->questionnaireVersion->sections as $section)
                                    <div class="rounded-xl bg-white border border-gray-200 overflow-hidden shadow-sm">
                                        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                            <h6 class="text-xs font-bold text-gray-900 uppercase">{{ $section->title }}</h6>
                                            @if($section->description)
                                                <p class="text-[11px] text-gray-500 mt-0.5">{{ $section->description }}</p>
                                            @endif
                                        </div>

                                        <div class="p-4 space-y-4 text-xs">
                                            @foreach($section->questions as $question)
                                                @php
                                                    // Récupération de la réponse associée à la session active du questionnaire
                                                    $answer = $journey->questionnaireSession?->answers?->where('question_id', $question->id)->first();
                                                @endphp

                                                <div class="border-b border-gray-100 pb-3 last:border-b-0 last:pb-0 space-y-1">
                                                    <p class="font-semibold text-gray-800">
                                                        <span class="text-indigo-600 font-mono mr-1">[{{ $question->code }}]</span> 
                                                        {{ $question->label }}
                                                    </p>
                                                    
                                                    <div class="pl-4 pt-1">
                                                        @if($answer)
                                                            <span class="font-semibold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded inline-block">
                                                                @if($answer->option)
                                                                    {{ $answer->option->label }} 
                                                                    @if($answer->option->numeric_value !== null)
                                                                        <span class="text-gray-400 font-normal ml-1">(Valeur/Score : {{ $answer->option->numeric_value }})</span>
                                                                    @endif
                                                                @elseif($answer->value)
                                                                    {{ $answer->value }}
                                                                @elseif($answer->value_json)
                                                                    {{ is_array($answer->value_json) ? implode(', ', $answer->value_json) : json_encode($answer->value_json) }}
                                                                @else
                                                                    Réponse enregistrée
                                                                @endif
                                                            </span>
                                                        @else
                                                            <span class="text-gray-400 italic">Non renseigné / Sans réponse</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            @empty
                <div class="p-8 text-center bg-gray-50 rounded-xl border border-gray-200">
                    <p class="text-xs text-gray-500 italic">Aucun diagnostic ou parcours trouvé pour ce bénéficiaire.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

    {{-- LISTE DES SUIVIS ET ACTIONS EXISTANTS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        
        {{-- Historique des Suivis --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-gray-900">Comptes Rendus de Suivi Enregistrés</h3>
            <div class="space-y-3">
                @forelse($beneficiary->followUps as $followUp)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs flex justify-between items-start">
                        <div>
                            <span class="text-gray-400">{{ $followUp->follow_up_date?->format('d/m/Y') }}</span>
                            <h5 class="font-bold text-gray-900">{{ $followUp->subject }}</h5>
                            <p class="text-gray-600 mt-1 line-clamp-2">{{ $followUp->observation }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('coach.followups.show', $followUp) }}" class="text-gray-600 font-semibold hover:underline">Voir</a>
                            <a href="{{ route('coach.followups.edit', $followUp) }}" class="text-indigo-600 font-semibold hover:underline">Modifier</a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 italic">Aucun suivi enregistré pour ce bénéficiaire.</p>
                @endforelse
            </div>
        </div>

        {{-- Historique des Actions & Rapports --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-gray-900">Actions & Rapports Générés</h3>
            <div class="space-y-3">
                @forelse($beneficiary->coachingActions as $action)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs flex justify-between items-start">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-semibold mb-1">{{ $action->action_type }}</span>
                            <h5 class="font-bold text-gray-900">{{ $action->title }}</h5>
                            <span class="text-gray-400 text-[10px]">Prévu le : {{ $action->action_date?->format('d/m/Y') }}</span>
                        </div>
                        <a href="{{ route('coach.actions.edit', $action) }}" class="text-indigo-600 font-semibold hover:underline">Modifier</a>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 italic">Aucune action enregistrée.</p>
                @endforelse

                @isset($beneficiary->reports)
                    @foreach($beneficiary->reports as $report)
                        <div class="p-3 bg-emerald-50/50 rounded-xl border border-emerald-100 text-xs flex justify-between items-start">
                            <div>
                                <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold mb-1">Rapport : {{ $report->report_type }}</span>
                                <h5 class="font-bold text-gray-900">{{ $report->title }}</h5>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('coach.reports.show', $report) }}" class="text-emerald-700 font-semibold hover:underline">Consulter</a>
                                <a href="{{ route('coach.reports.edit', $report) }}" class="text-indigo-600 font-semibold hover:underline">Modifier</a>
                            </div>
                        </div>
                    @endforeach
                @endisset
            </div>
        </div>

    </div>

    {{-- FORMULAIRES DE SUIVI, ACTIONS ET RAPPORTS COMPLETS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- 1. Enregistrement d'un Suivi (FollowUp Complet) --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h4 class="text-sm font-bold text-gray-900">Nouveau Compte Rendu de Suivi</h4>
            <form action="{{ route('coach.followups.store', $beneficiary) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="journey_id" value="{{ $beneficiary->journeys->first()?->id }}">
                
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Date de l'entretien *</label>
                    <input type="date" name="follow_up_date" required value="{{ date('Y-m-d') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Sujet *</label>
                    <input type="text" name="subject" required placeholder="Ex: Point d'étape plan de financement" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Observation / Progrès</label>
                    <textarea name="observation" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2" placeholder="Détails de l'échange..."></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Difficultés rencontrées</label>
                    <textarea name="difficulties" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2" placeholder="Obstacles identifiés..."></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Prochaines actions</label>
                    <textarea name="next_actions" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2" placeholder="Engagements pris..."></textarea>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Statut *</label>
                        <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 bg-white">
                            <option value="completed">Réalisé</option>
                            <option value="planned">Planifié</option>
                            <option value="cancelled">Annulé</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Prochaine date</label>
                        <input type="date" name="next_follow_up_date" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-sm transition">
                    Enregistrer le suivi
                </button>
            </form>
        </div>

        {{-- 2. Planification d'une Action de Coaching (CoachingAction Complet) --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h4 class="text-sm font-bold text-gray-900">Planifier une Action</h4>
            <form action="{{ route('coach.actions.store', $beneficiary) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="journey_id" value="{{ $beneficiary->journeys->first()?->id }}">

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Type d'Action *</label>
                    <select name="action_type" required class="w-full rounded-lg border border-gray-300 px-3 py-2 bg-white">
                        <option value="COACHING">Coaching</option>
                        <option value="FORMATION">Formation</option>
                        <option value="ACCOMPAGNEMENT">Accompagnement</option>
                        <option value="ORIENTATION">Orientation</option>
                        <option value="SUIVI">Suivi</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Titre *</label>
                    <input type="text" name="title" required placeholder="Ex: Atelier comptabilité" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2" placeholder="Détails de l'action..."></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Date de l'action *</label>
                    <input type="date" name="action_date" required value="{{ date('Y-m-d') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Statut *</label>
                    <select name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2 bg-white">
                        <option value="planned">Planifiée</option>
                        <option value="completed" selected>Réalisée</option>
                        <option value="cancelled">Annulée</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2" placeholder="Remarques additionnelles..."></textarea>
                </div>
                <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg shadow-sm transition">
                    Ajouter l'action
                </button>
            </form>
        </div>

        {{-- 3. Génération de Rapport (Report Complet) --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm space-y-4">
            <h4 class="text-sm font-bold text-gray-900">Rédiger un Rapport</h4>
            <form action="{{ route('coach.reports.store', $beneficiary) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" name="journey_id" value="{{ $beneficiary->journeys->first()?->id }}">
                
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Type de Rapport *</label>
                    <input type="text" name="report_type" required placeholder="Ex: Bilan de fin de parcours" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Titre *</label>
                    <input type="text" name="title" required placeholder="Titre du rapport" class="w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Contenu / Synthèse</label>
                    <textarea name="content" rows="6" class="w-full rounded-lg border border-gray-300 px-3 py-2" placeholder="Synthèse complète de l'accompagnement..."></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Format *</label>
                    <select name="format" required class="w-full rounded-lg border border-gray-300 px-3 py-2 bg-white">
                        <option value="pdf">PDF</option>
                        <option value="docx">Word (DOCX)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg shadow-sm transition">
                    Générer le rapport
                </button>
            </form>
        </div>
    </div>
</div>
@endsection