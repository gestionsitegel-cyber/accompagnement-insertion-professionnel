<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSection;
use App\Models\QuestionnaireVersion;
use App\Models\ResultRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PorteurProjet2BSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {

            /*
             * 1. Questionnaire et version
             */
            $questionnaire = Questionnaire::firstOrCreate(
                ['code' => 'porteur_projet_2b'],
                [
                    'name' => 'Questionnaire – Porteur de projet',
                    'description' => 'Évaluation de la clarté, de l’expérience, des ressources et de la préparation du porteur de projet.',
                    'status' => 'draft',
                ]
            );

            $version = QuestionnaireVersion::firstOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du questionnaire 2B – Porteur de projet.',
                    'status' => 'draft',
                ]
            );

            /*
             * 2. Options des questions notées
             */
            $scoredOptions = [
                ['code' => '0', 'label' => '0', 'numeric_value' => 0],
                ['code' => '1', 'label' => '1', 'numeric_value' => 1],
                ['code' => '2', 'label' => '2', 'numeric_value' => 2],
                ['code' => '3', 'label' => '3', 'numeric_value' => 3],
            ];

            /*
             * 3. Sections et questions
             */
            $sections = [
                [
                    'code' => 'clarte_idee',
                    'title' => 'A – Clarté de l’idée',
                    'description' => 'Évaluation de la définition du produit, des clients et de la connaissance du marché.',
                    'sort_order' => 1,
                    'questions' => [
                        [
                            'code' => '2B-A1',
                            'label' => 'Pouvez-vous dire ce que vous allez vendre et à qui ?',
                            'options' => [
                                'Non',
                                'Le produit, pas les clients',
                                'Oui, de façon générale',
                                'Oui, produit et clients précis',
                            ],
                        ],
                        [
                            'code' => '2B-A2',
                            'label' => 'Avez-vous parlé de votre produit à des clients potentiels ?',
                            'options' => [
                                'Non',
                                'Famille et amis seulement',
                                'Moins de 10 clients',
                                '10 ou plus, ou déjà vendu',
                            ],
                        ],
                        [
                            'code' => '2B-A3',
                            'label' => 'Connaissez-vous vos concurrents et leurs prix ?',
                            'options' => [
                                'Non',
                                'Je sais qu’il y en a',
                                'Quelques noms',
                                'Noms et prix',
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'experience',
                    'title' => 'B – Expérience',
                    'description' => 'Évaluation de l’expérience professionnelle, de la formation et de la gestion d’une activité.',
                    'sort_order' => 2,
                    'questions' => [
                        [
                            'code' => '2B-B1',
                            'label' => 'Avez-vous déjà travaillé dans ce domaine ?',
                            'options' => [
                                'Jamais',
                                'Moins de 6 mois',
                                '6 mois à 2 ans',
                                'Plus de 2 ans',
                            ],
                        ],
                        [
                            'code' => '2B-B2',
                            'label' => 'Avez-vous suivi une formation liée à l’activité ?',
                            'options' => [
                                'Aucune',
                                'Sensibilisation courte',
                                'Technique ou gestion',
                                'Les deux',
                            ],
                        ],
                        [
                            'code' => '2B-B3',
                            'label' => 'Avez-vous déjà géré de l’argent pour une activité ?',
                            'options' => [
                                'Jamais',
                                'Un peu, sans noter',
                                'En notant parfois',
                                'Cahier régulier',
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'ressources',
                    'title' => 'C – Ressources',
                    'description' => 'Évaluation de la connaissance des besoins financiers et de la disponibilité des ressources matérielles.',
                    'sort_order' => 3,
                    'questions' => [
                        [
                            'code' => '2B-C1',
                            'label' => 'Savez-vous combien il faut pour démarrer ?',
                            'options' => [
                                'Non',
                                'Idée vague',
                                'Estimation globale',
                                'Budget détaillé',
                            ],
                        ],
                        [
                            'code' => '2B-C2',
                            'label' => 'Quelle part de ce montant avez-vous déjà ?',
                            'options' => [
                                'Rien',
                                'Moins d’un quart',
                                'Un quart à la moitié',
                                'Plus de la moitié',
                            ],
                        ],
                        [
                            'code' => '2B-C3',
                            'label' => 'Avez-vous accès au lieu et au matériel nécessaires ?',
                            'options' => [
                                'Non',
                                'Je sais où les trouver',
                                'Accès partiel',
                                'Oui, tout',
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'preparation',
                    'title' => 'D – Préparation',
                    'description' => 'Évaluation de l’état d’avancement du projet, des démarches administratives et du temps disponible.',
                    'sort_order' => 4,
                    'questions' => [
                        [
                            'code' => '2B-D1',
                            'label' => 'Où en est votre projet ?',
                            'options' => [
                                'Idée, rien d’écrit',
                                'Quelques notes',
                                'Note conceptuelle ou PAPP',
                                'Plan d’affaires simplifié',
                            ],
                        ],
                        [
                            'code' => '2B-D2',
                            'label' => 'Votre activité est-elle enregistrée ?',
                            'options' => [
                                'Non, je ne sais pas comment',
                                'Non, je connais la démarche',
                                'En cours',
                                'Oui',
                            ],
                        ],
                        [
                            'code' => '2B-D3',
                            'label' => 'Combien de temps pouvez-vous consacrer au projet par semaine ?',
                            'options' => [
                                'Moins de 5 h',
                                '5 à 15 h',
                                '15 à 30 h',
                                'Plus de 30 h',
                            ],
                        ],
                    ],
                ],
            ];

            foreach ($sections as $sectionData) {
                $questionsData = $sectionData['questions'];
                unset($sectionData['questions']);

                $section = QuestionnaireSection::updateOrCreate(
                    [
                        'questionnaire_version_id' => $version->id,
                        'code' => $sectionData['code'],
                    ],
                    [
                        'title' => $sectionData['title'],
                        'description' => $sectionData['description'],
                        'sort_order' => $sectionData['sort_order'],
                    ]
                );

                foreach ($questionsData as $index => $questionData) {
                    $question = Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $questionData['code'],
                        ],
                        [
                            'label' => $questionData['label'],
                            'description' => null,
                            'question_type' => 'single_choice',
                            'is_required' => true,
                            'score_enabled' => true,
                            'sort_order' => $index + 1,
                            'validation_rules' => null,
                            'metadata' => [
                                'scale_min' => 0,
                                'scale_max' => 3,
                            ],
                        ]
                    );

                    foreach ($scoredOptions as $optionIndex => $option) {
                        QuestionOption::updateOrCreate(
                            [
                                'question_id' => $question->id,
                                'code' => $option['code'],
                            ],
                            [
                                'label' => $questionData['options'][$optionIndex],
                                'numeric_value' => $option['numeric_value'],
                                'sort_order' => $optionIndex + 1,
                                'metadata' => null,
                            ]
                        );
                    }
                }
            }

            /*
             * 4. Section des questions complémentaires
             */
            $complementarySection = QuestionnaireSection::updateOrCreate(
                [
                    'questionnaire_version_id' => $version->id,
                    'code' => 'complementaires',
                ],
                [
                    'title' => 'Questions complémentaires',
                    'description' => 'Informations complémentaires pour adapter l’accompagnement du porteur de projet.',
                    'sort_order' => 5,
                ]
            );

            /*
             * Q13 – Une seule difficulté principale
             */
            $q13 = Question::updateOrCreate(
                [
                    'section_id' => $complementarySection->id,
                    'code' => '2B-Q13',
                ],
                [
                    'label' => 'Quelle est votre principale difficulté ?',
                    'description' => null,
                    'question_type' => 'single_choice',
                    'is_required' => true,
                    'score_enabled' => false,
                    'sort_order' => 1,
                    'validation_rules' => null,
                    'metadata' => [
                        'allow_other' => true,
                    ],
                ]
            );

            $q13Options = [
                ['code' => 'manque_argent', 'label' => 'Manque d’argent pour démarrer'],
                ['code' => 'validation_marche', 'label' => 'Je ne sais pas si mon produit se vendra'],
                ['code' => 'manque_materiel', 'label' => 'Manque de matériel ou de local'],
                ['code' => 'demarches_administratives', 'label' => 'Démarches administratives'],
                ['code' => 'competences_techniques', 'label' => 'Compétences techniques'],
                ['code' => 'autre', 'label' => 'Autre'],
            ];

            foreach ($q13Options as $index => $option) {
                QuestionOption::updateOrCreate(
                    [
                        'question_id' => $q13->id,
                        'code' => $option['code'],
                    ],
                    [
                        'label' => $option['label'],
                        'numeric_value' => null,
                        'sort_order' => $index + 1,
                        'metadata' => null,
                    ]
                );
            }

            /*
             * Q14 – Appui souhaité (choix multiples)
             */
            $q14 = Question::updateOrCreate(
                [
                    'section_id' => $complementarySection->id,
                    'code' => '2B-Q14',
                ],
                [
                    'label' => 'Quel type d’appui souhaitez-vous ?',
                    'description' => 'Vous pouvez sélectionner plusieurs réponses.',
                    'question_type' => 'multiple_choice',
                    'is_required' => true,
                    'score_enabled' => false,
                    'sort_order' => 2,
                    'validation_rules' => null,
                    'metadata' => [
                        'selection' => 'multiple',
                    ],
                ]
            );

            $q14Options = [
                ['code' => 'ecrire_projet', 'label' => 'Écrire mon projet'],
                ['code' => 'trouver_financement', 'label' => 'Trouver un financement'],
                ['code' => 'formation_technique', 'label' => 'Formation technique'],
                ['code' => 'trouver_clients_fournisseurs', 'label' => 'Trouver des clients ou des fournisseurs'],
            ];

            foreach ($q14Options as $index => $option) {
                QuestionOption::updateOrCreate(
                    [
                        'question_id' => $q14->id,
                        'code' => $option['code'],
                    ],
                    [
                        'label' => $option['label'],
                        'numeric_value' => null,
                        'sort_order' => $index + 1,
                        'metadata' => null,
                    ]
                );
            }

            /*
             * Q15 – Disponibilité (choix multiples)
             */
            $q15 = Question::updateOrCreate(
                [
                    'section_id' => $complementarySection->id,
                    'code' => '2B-Q15',
                ],
                [
                    'label' => 'Quelles sont vos disponibilités ?',
                    'description' => 'Vous pouvez sélectionner plusieurs réponses.',
                    'question_type' => 'multiple_choice',
                    'is_required' => true,
                    'score_enabled' => false,
                    'sort_order' => 3,
                    'validation_rules' => null,
                    'metadata' => [
                        'selection' => 'multiple',
                    ],
                ]
            );

            $q15Options = [
                ['code' => 'matin', 'label' => 'Matin'],
                ['code' => 'apres_midi', 'label' => 'Après-midi'],
                ['code' => 'samedi', 'label' => 'Samedi'],
            ];

            foreach ($q15Options as $index => $option) {
                QuestionOption::updateOrCreate(
                    [
                        'question_id' => $q15->id,
                        'code' => $option['code'],
                    ],
                    [
                        'label' => $option['label'],
                        'numeric_value' => null,
                        'sort_order' => $index + 1,
                        'metadata' => null,
                    ]
                );
            }

            /*
             * 5. Règles d'interprétation
             *
             * Score total : 12 questions × 3 points = 36.
             */
            $results = [
                [
                    'score_key' => 'porteur_projet_2b_total',
                    'min_score' => 0,
                    'max_score' => 11,
                    'result_code' => 'project_to_clarify',
                    'result_label' => 'Projet à clarifier',
                    'description' => 'Votre projet nécessite encore un travail de clarification. Un accompagnement est recommandé pour préciser votre idée, mieux connaître vos clients et identifier les premières ressources nécessaires.',
                    'priority' => 1,
                ],
                [
                    'score_key' => 'porteur_projet_2b_total',
                    'min_score' => 12,
                    'max_score' => 20,
                    'result_code' => 'project_in_construction',
                    'result_label' => 'Projet en construction',
                    'description' => 'Votre projet présente déjà certains éléments de préparation. Plusieurs aspects restent toutefois à consolider, notamment les ressources, l’expérience ou la connaissance du marché.',
                    'priority' => 2,
                ],
                [
                    'score_key' => 'porteur_projet_2b_total',
                    'min_score' => 21,
                    'max_score' => 28,
                    'result_code' => 'project_advanced',
                    'result_label' => 'Projet assez avancé',
                    'description' => 'Votre projet dispose d’une base encourageante. Il convient maintenant de renforcer les éléments encore incomplets afin de préparer son lancement dans de bonnes conditions.',
                    'priority' => 3,
                ],
                [
                    'score_key' => 'porteur_projet_2b_total',
                    'min_score' => 29,
                    'max_score' => 36,
                    'result_code' => 'project_well_prepared',
                    'result_label' => 'Projet bien préparé',
                    'description' => 'Votre projet présente un bon niveau de préparation. Vous disposez de plusieurs éléments nécessaires à son lancement. Un accompagnement ciblé peut vous aider à finaliser les derniers points.',
                    'priority' => 4,
                ],
            ];

            foreach ($results as $result) {
                ResultRule::updateOrCreate(
                    [
                        'questionnaire_version_id' => $version->id,
                        'score_key' => $result['score_key'],
                        'result_code' => $result['result_code'],
                    ],
                    [
                        'min_score' => $result['min_score'],
                        'max_score' => $result['max_score'],
                        'result_label' => $result['result_label'],
                        'description' => $result['description'],
                        'action' => 'display_result',
                        'target_journey_type' => null,
                        'priority' => $result['priority'],
                        'is_active' => true,
                    ]
                );
            }
        });

        $this->command?->info(
            'Questionnaire 2B – Porteur de projet : sections, questions, options et règles de résultats enregistrées.'
        );
    }
}
