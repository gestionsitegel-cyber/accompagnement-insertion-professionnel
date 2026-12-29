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

class EntrepriseActivite2CSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {

            /*
             * 1. Questionnaire et version initiale.
             */
            $questionnaire = Questionnaire::firstOrCreate(
                ['code' => 'entreprise_activite_2c'],
                [
                    'name' => 'Questionnaire – Entreprise en activité',
                    'description' => 'Questionnaire d’évaluation de la gestion financière, du marché, de la production, de l’organisation et de la formalisation d’une entreprise en activité.',
                    'status' => 'draft',
                ]
            );

            $version = QuestionnaireVersion::firstOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du questionnaire Entreprise en activité.',
                    'status' => 'draft',
                ]
            );

            /*
             * 2. Sections et questions.
             *
             * Les 12 questions principales sont notées de 0 à 3.
             */
            $sections = [
                [
                    'code' => 'A',
                    'title' => 'Gestion financière',
                    'questions' => [
                        [
                            'code' => '2C-A1',
                            'label' => 'Notez-vous vos ventes et vos dépenses ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Jamais', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'De temps en temps', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Chaque semaine', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Chaque jour', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-A2',
                            'label' => 'Séparez-vous l’argent de l’activité et celui de la famille ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Rarement', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Le plus souvent', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Toujours', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-A3',
                            'label' => 'Savez-vous si vous avez gagné ou perdu de l’argent le mois dernier ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Une impression', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'À peu près', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Oui, chiffre calculé', 'numeric_value' => 3],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'B',
                    'title' => 'Marché et ventes',
                    'questions' => [
                        [
                            'code' => '2C-B1',
                            'label' => 'Vos ventes des 6 derniers mois sont…',
                            'options' => [
                                ['code' => '0', 'label' => 'En forte baisse', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'En légère baisse', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Stables', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'En hausse', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-B2',
                            'label' => 'Combien de clients réguliers avez-vous ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Aucun', 'numeric_value' => 0],
                                ['code' => '1', 'label' => '1 à 4', 'numeric_value' => 1],
                                ['code' => '2', 'label' => '5 à 19', 'numeric_value' => 2],
                                ['code' => '3', 'label' => '20 ou plus', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-B3',
                            'label' => 'Comment fixez-vous vos prix ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Comme les voisins', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Selon le client', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'En regardant mes coûts', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Coûts + marge calculés', 'numeric_value' => 3],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'C',
                    'title' => 'Production et organisation',
                    'questions' => [
                        [
                            'code' => '2C-C1',
                            'label' => 'Rencontrez-vous des difficultés d’approvisionnement ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Très souvent', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Souvent', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Parfois', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Rarement', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-C2',
                            'label' => 'Avez-vous subi des pertes de production ou de stock au cours des 6 derniers mois ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Importantes', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Moyennes', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Faibles', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Quasi nulles', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-C3',
                            'label' => 'Les tâches de vos employés sont-elles définies ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Je fais tout, débordé', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Non définies', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Définies à l’oral', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Définies et suivies', 'numeric_value' => 3],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'D',
                    'title' => 'Formalisation et financement',
                    'questions' => [
                        [
                            'code' => '2C-D1',
                            'label' => 'Votre entreprise est-elle enregistrée ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'En cours', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Oui', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Oui, à jour des déclarations', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-D2',
                            'label' => 'Disposez-vous d’un compte bancaire ou de microfinance pour l’activité ?',
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Compte personnel seulement', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Oui, peu utilisé', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Oui, utilisé', 'numeric_value' => 3],
                            ],
                        ],
                        [
                            'code' => '2C-D3',
                            'label' => 'Avez-vous déjà obtenu un crédit pour l’activité ?',
                            'description' => 'À surveiller lors des tests : une entreprise autofinancée ne doit pas être pénalisée automatiquement parce qu’elle n’a jamais demandé de crédit.',
                            'options' => [
                                ['code' => '0', 'label' => 'Jamais demandé', 'numeric_value' => 0],
                                ['code' => '1', 'label' => 'Demandé et refusé', 'numeric_value' => 1],
                                ['code' => '2', 'label' => 'Oui, remboursement difficile', 'numeric_value' => 2],
                                ['code' => '3', 'label' => 'Oui, remboursé à temps', 'numeric_value' => 3],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'COMPLEMENTAIRES',
                    'title' => 'Informations complémentaires',
                    'questions' => [
                        [
                            'code' => '2C-Q13',
                            'label' => 'Quelle est votre principale difficulté ?',
                            'type' => 'single_choice',
                            'score_enabled' => false,
                            'required' => true,
                            'metadata' => [
                                'allow_other' => true,
                            ],
                            'options' => [
                                ['code' => 'financement', 'label' => 'Financement'],
                                ['code' => 'clients', 'label' => 'Clients'],
                                ['code' => 'approvisionnement', 'label' => 'Approvisionnement'],
                                ['code' => 'materiel', 'label' => 'Matériel'],
                                ['code' => 'techniques_production', 'label' => 'Techniques de production'],
                                ['code' => 'gestion', 'label' => 'Gestion'],
                                ['code' => 'autre', 'label' => 'Autre'],
                            ],
                        ],
                        [
                            'code' => '2C-Q14',
                            'label' => 'Quel type d’appui souhaitez-vous recevoir ?',
                            'type' => 'multiple_choice',
                            'score_enabled' => false,
                            'required' => true,
                            'metadata' => [
                                'selection' => 'multiple',
                            ],
                            'options' => [
                                ['code' => 'gestion_comptabilite', 'label' => 'Gestion et comptabilité'],
                                ['code' => 'financement', 'label' => 'Financement'],
                                ['code' => 'mise_en_relation', 'label' => 'Mise en relation clients/fournisseurs'],
                                ['code' => 'accompagnement_technique', 'label' => 'Accompagnement technique'],
                                ['code' => 'formation_personnel', 'label' => 'Formation du personnel'],
                            ],
                        ],
                        [
                            'code' => '2C-Q15',
                            'label' => 'Quelles sont vos disponibilités ?',
                            'type' => 'multiple_choice',
                            'score_enabled' => false,
                            'required' => true,
                            'metadata' => [
                                'selection' => 'multiple',
                            ],
                            'options' => [
                                ['code' => 'matin', 'label' => 'Matin'],
                                ['code' => 'apres_midi', 'label' => 'Après-midi'],
                                ['code' => 'samedi', 'label' => 'Samedi'],
                            ],
                        ],
                    ],
                ],
            ];

            /*
             * 3. Création ou mise à jour des sections,
             *    questions et options.
             */
            foreach ($sections as $sectionIndex => $sectionData) {
                $section = QuestionnaireSection::updateOrCreate(
                    [
                        'questionnaire_version_id' => $version->id,
                        'code' => $sectionData['code'],
                    ],
                    [
                        'title' => $sectionData['title'],
                        'description' => null,
                        'sort_order' => $sectionIndex + 1,
                    ]
                );

                foreach ($sectionData['questions'] as $questionIndex => $questionData) {
                    $type = $questionData['type'] ?? 'single_choice';
                    $scoreEnabled = $questionData['score_enabled'] ?? true;
                    $required = $questionData['required'] ?? true;

                    $metadata = $questionData['metadata'] ?? (
                        $scoreEnabled
                            ? [
                                'scale_min' => 0,
                                'scale_max' => 3,
                            ]
                            : (
                                $type === 'multiple_choice'
                                    ? ['selection' => 'multiple']
                                    : null
                            )
                    );

                    $question = Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $questionData['code'],
                        ],
                        [
                            'label' => $questionData['label'],
                            'description' => $questionData['description'] ?? null,
                            'question_type' => $type,
                            'is_required' => $required,
                            'score_enabled' => $scoreEnabled,
                            'sort_order' => $questionIndex + 1,
                            'validation_rules' => null,
                            'metadata' => $metadata,
                        ]
                    );

                    foreach ($questionData['options'] as $optionIndex => $optionData) {
                        QuestionOption::updateOrCreate(
                            [
                                'question_id' => $question->id,
                                'code' => $optionData['code'],
                            ],
                            [
                                'label' => $optionData['label'],
                                'numeric_value' => $optionData['numeric_value'] ?? null,
                                'sort_order' => $optionIndex + 1,
                                'metadata' => null,
                            ]
                        );
                    }
                }
            }

            /*
             * 4. Règles d'interprétation du score global.
             *
             * Score maximal : 12 questions × 3 points = 36.
             */
            $resultRules = [
                [
                    'score_key' => 'entreprise_activite_2c_total',
                    'min_score' => 0,
                    'max_score' => 11,
                    'result_code' => 'business_management_to_strengthen',
                    'result_label' => 'Gestion à renforcer',
                    'description' => 'Les pratiques de gestion de l’entreprise nécessitent un renforcement prioritaire.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 1,
                    'is_active' => true,
                ],
                [
                    'score_key' => 'entreprise_activite_2c_total',
                    'min_score' => 12,
                    'max_score' => 20,
                    'result_code' => 'business_management_in_progress',
                    'result_label' => 'Gestion en construction',
                    'description' => 'Certaines pratiques sont en place, mais plusieurs domaines nécessitent encore un accompagnement.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 2,
                    'is_active' => true,
                ],
                [
                    'score_key' => 'entreprise_activite_2c_total',
                    'min_score' => 21,
                    'max_score' => 28,
                    'result_code' => 'business_management_developing',
                    'result_label' => 'Gestion relativement maîtrisée',
                    'description' => 'L’entreprise dispose de pratiques relativement établies, qui peuvent être consolidées.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 3,
                    'is_active' => true,
                ],
                [
                    'score_key' => 'entreprise_activite_2c_total',
                    'min_score' => 29,
                    'max_score' => 36,
                    'result_code' => 'business_management_well_established',
                    'result_label' => 'Gestion bien structurée',
                    'description' => 'Les pratiques de gestion sont largement établies. L’entreprise peut travailler sur la consolidation et le développement de ses activités.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 4,
                    'is_active' => true,
                ],
            ];

            foreach ($resultRules as $rule) {
                ResultRule::updateOrCreate(
                    [
                        'questionnaire_version_id' => $version->id,
                        'score_key' => $rule['score_key'],
                        'result_code' => $rule['result_code'],
                    ],
                    $rule
                );
            }
        });
    }
}