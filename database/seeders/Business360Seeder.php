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

class Business360Seeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            /*
             * 1. Questionnaire et version initiale.
             */
            $questionnaire = Questionnaire::firstOrCreate(
                ['code' => 'business_360'],
                [
                    'name' => 'Diagnostic Entrepreneur en Activité 360°',
                    'description' => 'Diagnostic global de la gouvernance, de la gestion, des opérations et du développement des entreprises.',
                    'status' => 'draft',
                ]
            );

            $version = QuestionnaireVersion::firstOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du diagnostic Entrepreneur en Activité 360°.',
                    'status' => 'draft',
                ]
            );

            /*
             * 2. Échelle commune aux questions notées.
             */
            $scaleOptions = [
                ['code' => '1', 'label' => 'Jamais', 'numeric_value' => 1],
                ['code' => '2', 'label' => 'Rarement', 'numeric_value' => 2],
                ['code' => '3', 'label' => 'Parfois', 'numeric_value' => 3],
                [
                    'code' => '4',
                    'label' => 'La plupart du temps',
                    'numeric_value' => 4,
                ],
                [
                    'code' => '5',
                    'label' => 'Systématiquement',
                    'numeric_value' => 5,
                ],
            ];

            /*
             * 3. Définition des sections et de leurs questions.
             *
             * Les informations générales de l'entreprise sont saisies
             * séparément dans le formulaire Enterprise.
             */
            $sections = [
                [
                    'code' => 'A1',
                    'title' => 'Vision stratégique',
                    'questions' => [
                        ['code' => 'B360_A1_01', 'label' => 'L’entreprise dispose d’une vision claire de son avenir.'],
                        ['code' => 'B360_A1_02', 'label' => 'Les objectifs stratégiques de l’entreprise sont définis.'],
                        ['code' => 'B360_A1_03', 'label' => 'L’entreprise dispose d’un business plan.'],
                        ['code' => 'B360_A1_04', 'label' => 'Le personnel connaît les objectifs de l’entreprise.'],
                        ['code' => 'B360_A1_05', 'label' => 'Les performances de l’entreprise sont régulièrement suivies.'],
                    ],
                    'open_questions' => [
                        ['code' => 'B360_A1_O01', 'label' => 'Quels sont les objectifs prioritaires de l’entreprise ?'],
                        ['code' => 'B360_A1_O02', 'label' => 'Quels sont les principaux défis stratégiques de l’entreprise ?'],
                    ],
                ],
                [
                    'code' => 'A2',
                    'title' => 'Gouvernance organisationnelle',
                    'questions' => [
                        ['code' => 'B360_A2_01', 'label' => 'Les rôles et fonctions sont clairement définis dans l’entreprise.'],
                        ['code' => 'B360_A2_02', 'label' => 'Des réunions de coordination sont organisées.'],
                        ['code' => 'B360_A2_03', 'label' => 'Les décisions importantes sont documentées.'],
                        ['code' => 'B360_A2_04', 'label' => 'Les responsabilités attribuées sont respectées.'],
                        ['code' => 'B360_A2_05', 'label' => 'L’entreprise dispose de procédures internes.'],
                    ],
                ],
                [
                    'code' => 'B1',
                    'title' => 'Gestion financière',
                    'questions' => [
                        ['code' => 'B360_B1_01', 'label' => 'La comptabilité de l’entreprise est tenue régulièrement.'],
                        ['code' => 'B360_B1_02', 'label' => 'Les dépenses sont planifiées.'],
                        ['code' => 'B360_B1_03', 'label' => 'La trésorerie est suivie régulièrement.'],
                        ['code' => 'B360_B1_04', 'label' => 'Les états financiers de l’entreprise sont disponibles.'],
                        ['code' => 'B360_B1_05', 'label' => 'Un budget annuel est établi.'],
                        ['code' => 'B360_B1_06', 'label' => 'Les coûts de l’entreprise sont contrôlés.'],
                    ],
                ],
                [
                    'code' => 'B2',
                    'title' => 'Accès au financement',
                    'questions' => [
                        ['code' => 'B360_B2_01', 'label' => 'L’entreprise dispose d’un compte bancaire adapté à ses activités.'],
                        ['code' => 'B360_B2_02', 'label' => 'L’entreprise peut accéder à des crédits ou financements adaptés.'],
                        ['code' => 'B360_B2_03', 'label' => 'Les besoins de financement de l’entreprise sont identifiés.'],
                        ['code' => 'B360_B2_04', 'label' => 'L’entreprise connaît des partenaires de financement potentiels.'],
                    ],
                    'open_questions' => [
                        ['code' => 'B360_B2_O01', 'label' => 'Quels sont les besoins de financement actuels de l’entreprise ?'],
                        ['code' => 'B360_B2_O02', 'label' => 'Quels obstacles l’entreprise rencontre-t-elle pour obtenir un financement ?'],
                    ],
                ],
                [
                    'code' => 'C',
                    'title' => 'Gestion des ressources humaines',
                    'questions' => [
                        ['code' => 'B360_C_01', 'label' => 'L’entreprise dispose d’un organigramme adapté à son activité.'],
                        ['code' => 'B360_C_02', 'label' => 'Les postes et les responsabilités sont décrits.'],
                        ['code' => 'B360_C_03', 'label' => 'Le personnel bénéficie de formations adaptées.'],
                        ['code' => 'B360_C_04', 'label' => 'La performance du personnel est évaluée.'],
                        ['code' => 'B360_C_05', 'label' => 'Des mécanismes de motivation du personnel existent.'],
                        ['code' => 'B360_C_06', 'label' => 'Les règles de sécurité au travail sont respectées.'],
                    ],
                    'open_questions' => [
                        ['code' => 'B360_C_O01', 'label' => 'Quels sont les besoins de formation ou de renforcement des capacités du personnel ?'],
                        ['code' => 'B360_C_O02', 'label' => 'Quels sont les principaux problèmes de ressources humaines rencontrés ?'],
                    ],
                ],
                [
                    'code' => 'D',
                    'title' => 'Production et opérations',
                    'questions' => [
                        ['code' => 'B360_D_01', 'label' => 'La production ou la réalisation des services est planifiée.'],
                        ['code' => 'B360_D_02', 'label' => 'Les équipements sont adaptés aux activités de l’entreprise.'],
                        ['code' => 'B360_D_03', 'label' => 'Les matières premières et intrants nécessaires sont disponibles.'],
                        ['code' => 'B360_D_04', 'label' => 'Les pertes et gaspillages sont contrôlés.'],
                        ['code' => 'B360_D_05', 'label' => 'La qualité des produits ou services est suivie.'],
                        ['code' => 'B360_D_06', 'label' => 'Les stocks sont gérés régulièrement.'],
                    ],
                    'open_questions' => [
                        ['code' => 'B360_D_O01', 'label' => 'Quels sont les principaux problèmes opérationnels de l’entreprise ?'],
                        ['code' => 'B360_D_O02', 'label' => 'Quels équipements ou améliorations techniques sont nécessaires ?'],
                    ],
                ],
                [
                    'code' => 'E',
                    'title' => 'Marketing et accès au marché',
                    'questions' => [
                        ['code' => 'B360_E_01', 'label' => 'L’entreprise dispose d’une stratégie marketing.'],
                        ['code' => 'B360_E_02', 'label' => 'L’entreprise assure un suivi de ses clients.'],
                        ['code' => 'B360_E_03', 'label' => 'Les prix sont définis en tenant compte des coûts et du marché.'],
                        ['code' => 'B360_E_04', 'label' => 'L’entreprise utilise les réseaux sociaux pour promouvoir ses activités.'],
                        ['code' => 'B360_E_05', 'label' => 'Les ventes sont suivies régulièrement.'],
                        ['code' => 'B360_E_06', 'label' => 'L’entreprise met en place des actions pour fidéliser ses clients.'],
                    ],
                    'open_questions' => [
                        ['code' => 'B360_E_O01', 'label' => 'Quels sont les principaux marchés de l’entreprise ?'],
                        ['code' => 'B360_E_O02', 'label' => 'Qui sont les principaux concurrents de l’entreprise ?'],
                        ['code' => 'B360_E_O03', 'label' => 'Quels obstacles limitent le développement commercial de l’entreprise ?'],
                    ],
                ],
                [
                    'code' => 'F',
                    'title' => 'Digitalisation et innovation',
                    'questions' => [
                        ['code' => 'B360_F_01', 'label' => 'L’entreprise utilise des outils numériques dans ses activités.'],
                        ['code' => 'B360_F_02', 'label' => 'Les données et documents importants sont archivés numériquement.'],
                        ['code' => 'B360_F_03', 'label' => 'Des outils numériques sont utilisés pour la comptabilité ou la gestion financière.'],
                        ['code' => 'B360_F_04', 'label' => 'L’entreprise utilise internet pour vendre ses produits ou services.'],
                        ['code' => 'B360_F_05', 'label' => 'L’entreprise développe ou adopte de nouvelles idées, méthodes ou solutions.'],
                    ],
                ],
                [
                    'code' => 'G1',
                    'title' => 'Environnement',
                    'questions' => [
                        ['code' => 'B360_G1_01', 'label' => 'Les déchets issus des activités sont gérés de manière appropriée.'],
                        ['code' => 'B360_G1_02', 'label' => 'L’entreprise veille à préserver les ressources naturelles.'],
                        ['code' => 'B360_G1_03', 'label' => 'L’entreprise adopte des pratiques respectueuses de l’environnement.'],
                        ['code' => 'B360_G1_04', 'label' => 'La consommation d’énergie est suivie ou maîtrisée.'],
                    ],
                ],
                [
                    'code' => 'G2',
                    'title' => 'Inclusion sociale',
                    'questions' => [
                        ['code' => 'B360_G2_01', 'label' => 'Les femmes participent aux décisions importantes de l’entreprise.'],
                        ['code' => 'B360_G2_02', 'label' => 'Les jeunes bénéficient d’opportunités au sein de l’entreprise.'],
                        ['code' => 'B360_G2_03', 'label' => 'L’entreprise encourage l’inclusion et l’égalité des chances.'],
                    ],
                ],
                [
                    'code' => 'H',
                    'title' => 'Risques et résilience',
                    'questions' => [
                        ['code' => 'B360_H_01', 'label' => 'Les principaux risques susceptibles d’affecter l’entreprise sont identifiés.'],
                        ['code' => 'B360_H_02', 'label' => 'L’entreprise dispose d’assurances adaptées à ses activités et à ses risques.'],
                        ['code' => 'B360_H_03', 'label' => 'L’entreprise dispose d’un plan de gestion des crises ou imprévus.'],
                        ['code' => 'B360_H_04', 'label' => 'Les données importantes de l’entreprise sont protégées.'],
                    ],
                    'open_questions' => [
                        ['code' => 'B360_H_O01', 'label' => 'Quels sont les principaux risques auxquels l’entreprise est exposée ?'],
                        ['code' => 'B360_H_O02', 'label' => 'Comment l’entreprise réagit-elle aux situations imprévues ?'],
                    ],
                ],
                [
                    'code' => 'I',
                    'title' => 'Partenariats et réseautage',
                    'questions' => [
                        ['code' => 'B360_I_01', 'label' => 'L’entreprise travaille avec des partenaires utiles à son développement.'],
                        ['code' => 'B360_I_02', 'label' => 'L’entreprise appartient à des réseaux ou organisations professionnelles.'],
                        ['code' => 'B360_I_03', 'label' => 'L’entreprise collabore avec des projets ou programmes d’appui.'],
                        ['code' => 'B360_I_04', 'label' => 'L’entreprise participe à des foires, salons ou événements professionnels.'],
                    ],
                ],
                [
                    'code' => 'J',
                    'title' => 'Performance globale',
                    'questions' => [
                        ['code' => 'B360_J_01', 'label' => 'L’entreprise atteint ses objectifs de rentabilité.'],
                        ['code' => 'B360_J_02', 'label' => 'L’organisation interne permet de réaliser efficacement les activités.'],
                        ['code' => 'B360_J_03', 'label' => 'L’entreprise est capable d’innover et de s’adapter.'],
                        ['code' => 'B360_J_04', 'label' => 'Les clients sont globalement satisfaits des produits ou services.'],
                        ['code' => 'B360_J_05', 'label' => 'L’entreprise dispose d’un potentiel de croissance.'],
                    ],
                ],
                [
                    'code' => 'K',
                    'title' => 'Besoins d’accompagnement',
                    'questions' => [
                        [
                            'code' => 'B360_K_01',
                            'label' => 'Quels domaines de formation seraient utiles à l’entreprise ?',
                            'type' => 'multiple_choice',
                            'score_enabled' => false,
                            'required' => false,
                            'options' => [
                                ['code' => 'gestion_financiere', 'label' => 'Gestion financière'],
                                ['code' => 'marketing', 'label' => 'Marketing'],
                                ['code' => 'comptabilite', 'label' => 'Comptabilité'],
                                ['code' => 'leadership', 'label' => 'Leadership'],
                                ['code' => 'ressources_humaines', 'label' => 'Gestion des ressources humaines'],
                                ['code' => 'production', 'label' => 'Production'],
                                ['code' => 'digitalisation', 'label' => 'Digitalisation'],
                                ['code' => 'recherche_financement', 'label' => 'Recherche de financement'],
                                ['code' => 'developpement_entreprise', 'label' => 'Développement de l’entreprise'],
                                ['code' => 'autre', 'label' => 'Autre (à préciser)'],
                            ],
                        ],
                        [
                            'code' => 'B360_K_02',
                            'label' => 'Quels types d’appui technique l’entreprise souhaite-t-elle recevoir ?',
                            'type' => 'multiple_choice',
                            'score_enabled' => false,
                            'required' => false,
                            'options' => [
                                ['code' => 'business_plan', 'label' => 'Élaboration ou actualisation du business plan'],
                                ['code' => 'structuration', 'label' => 'Structuration de l’organisation'],
                                ['code' => 'acces_marche', 'label' => 'Accès aux marchés'],
                                ['code' => 'certification_qualite', 'label' => 'Certification et qualité'],
                                ['code' => 'acces_financement', 'label' => 'Accès au financement'],
                                ['code' => 'formalisation', 'label' => 'Formalisation administrative'],
                                ['code' => 'numerique', 'label' => 'Transformation numérique'],
                                ['code' => 'coaching', 'label' => 'Coaching entrepreneurial'],
                                ['code' => 'autre', 'label' => 'Autre (à préciser)'],
                            ],
                        ],
                    ],
                ],
            ];

            /*
             * 4. Création ou mise à jour des sections, questions et options.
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

                $questionIndex = 0;

                foreach ($sectionData['questions'] as $questionData) {
                    $questionIndex++;

                    $type = $questionData['type'] ?? 'scale';
                    $scoreEnabled = $questionData['score_enabled'] ?? true;
                    $required = $questionData['required'] ?? true;

                    $question = Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $questionData['code'],
                        ],
                        [
                            'label' => $questionData['label'],
                            'description' => null,
                            'question_type' => $type,
                            'is_required' => $required,
                            'score_enabled' => $scoreEnabled,
                            'sort_order' => $questionIndex,
                            'validation_rules' => null,
                            'metadata' => $type === 'scale'
                                ? [
                                    'scale_min' => 1,
                                    'scale_max' => 5,
                                ]
                                : (
                                    $type === 'multiple_choice'
                                        ? [
                                            'selection' => 'multiple',
                                            'allow_other' => true,
                                        ]
                                        : null
                                ),
                        ]
                    );

                    if ($type === 'scale') {
                        $options = $scaleOptions;
                    } else {
                        $options = $questionData['options'] ?? [];
                    }

                    foreach ($options as $optionIndex => $optionData) {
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

                /*
                 * Les questions ouvertes sont ajoutées après les questions
                 * notées de la section.
                 */
                foreach ($sectionData['open_questions'] ?? [] as $openData) {
                    $questionIndex++;

                    Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $openData['code'],
                        ],
                        [
                            'label' => $openData['label'],
                            'description' => null,
                            'question_type' => 'textarea',
                            'is_required' => false,
                            'score_enabled' => false,
                            'sort_order' => $questionIndex,
                            'validation_rules' => [
                                'max' => 2000,
                            ],
                            'metadata' => null,
                        ]
                    );
                }
            }

            /*
             * 5. Règles d'interprétation du score global.
             *
             * Le score global sera calculé par le futur contrôleur comme
             * la moyenne des pourcentages des 13 sections notées.
             */
            $resultRules = [
                [
                    'score_key' => 'business_360_global',
                    'min_score' => 0,
                    'max_score' => 39.9999,
                    'result_code' => 'needs_strengthening',
                    'result_label' => 'Niveau à renforcer',
                    'description' => 'Les pratiques de gestion doivent être renforcées en priorité.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 1,
                    'is_active' => true,
                ],
                [
                    'score_key' => 'business_360_global',
                    'min_score' => 40,
                    'max_score' => 59.9999,
                    'result_code' => 'intermediate',
                    'result_label' => 'Niveau intermédiaire',
                    'description' => 'Les pratiques existantes doivent être consolidées.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 2,
                    'is_active' => true,
                ],
                [
                    'score_key' => 'business_360_global',
                    'min_score' => 60,
                    'max_score' => 79.9999,
                    'result_code' => 'satisfactory',
                    'result_label' => 'Niveau satisfaisant',
                    'description' => 'Les pratiques sont relativement établies et peuvent être améliorées.',
                    'action' => 'display_result',
                    'target_journey_type' => null,
                    'priority' => 3,
                    'is_active' => true,
                ],
                [
                    'score_key' => 'business_360_global',
                    'min_score' => 80,
                    'max_score' => 100,
                    'result_code' => 'advanced',
                    'result_label' => 'Niveau avancé',
                    'description' => 'Les pratiques déclarées sont largement établies.',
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
