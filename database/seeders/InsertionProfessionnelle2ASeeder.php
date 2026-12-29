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

class InsertionProfessionnelle2ASeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {

            /*
             * 1. Questionnaire et version initiale.
             */
            $questionnaire = Questionnaire::firstOrCreate(
                ['code' => 'insertion_professionnelle_2a'],
                [
                    'name' => 'Questionnaire – Insertion professionnelle',
                    'description' => 'Évaluation de la préparation du bénéficiaire à l’insertion professionnelle : projet, compétences, recherche d’emploi et conditions de disponibilité.',
                    'status' => 'draft',
                ]
            );

            $version = QuestionnaireVersion::firstOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du questionnaire d’insertion professionnelle 2A.',
                    'status' => 'draft',
                ]
            );

            /*
             * 2. Définition des sections et des questions.
             *
             * Sections A à D : 12 questions notées.
             * Section E : 3 questions complémentaires non notées.
             */
            $sections = [

                /*
                 * A. Projet professionnel
                 */
                [
                    'code' => 'A',
                    'title' => 'A. Projet professionnel',
                    'description' => 'Évaluation de la clarté du métier visé et de la connaissance du marché de l’emploi.',
                    'questions' => [
                        [
                            'code' => '2A-A1',
                            'label' => 'Savez-vous quel métier ou poste vous visez ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non, pas du tout', 'value' => 0],
                                ['code' => '1', 'label' => 'J’hésite entre plusieurs domaines', 'value' => 1],
                                ['code' => '2', 'label' => 'Un domaine, pas le poste', 'value' => 2],
                                ['code' => '3', 'label' => 'Oui, un poste précis', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-A2',
                            'label' => 'Connaissez-vous des entreprises qui recrutent pour ce métier dans votre zone ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Aucune', 'value' => 0],
                                ['code' => '1', 'label' => '1 ou 2 de nom', 'value' => 1],
                                ['code' => '2', 'label' => 'Plusieurs, sans contact', 'value' => 2],
                                ['code' => '3', 'label' => 'Plusieurs, dont une avec contact', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-A3',
                            'label' => 'Avez-vous déjà travaillé dans ce domaine (stage, emploi, bénévolat) ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Jamais', 'value' => 0],
                                ['code' => '1', 'label' => 'Moins de 3 mois', 'value' => 1],
                                ['code' => '2', 'label' => '3 à 12 mois', 'value' => 2],
                                ['code' => '3', 'label' => 'Plus de 12 mois', 'value' => 3],
                            ],
                        ],
                    ],
                ],

                /*
                 * B. Compétences
                 */
                [
                    'code' => 'B',
                    'title' => 'B. Compétences',
                    'description' => 'Évaluation des compétences, de la formation et de la capacité à valoriser ses acquis.',
                    'questions' => [
                        [
                            'code' => '2A-B1',
                            'label' => 'Votre formation correspond-elle au métier visé ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'value' => 0],
                                ['code' => '1', 'label' => 'En partie', 'value' => 1],
                                ['code' => '2', 'label' => 'Oui, sans diplôme', 'value' => 2],
                                ['code' => '3', 'label' => 'Oui, avec diplôme', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-B2',
                            'label' => 'Savez-vous utiliser un ordinateur ou un smartphone pour le travail ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'value' => 0],
                                ['code' => '1', 'label' => 'Téléphone et WhatsApp seulement', 'value' => 1],
                                ['code' => '2', 'label' => 'Les bases', 'value' => 2],
                                ['code' => '3', 'label' => 'Oui, à l’aise', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-B3',
                            'label' => 'Pouvez-vous citer 3 compétences avec un exemple ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'value' => 0],
                                ['code' => '1', 'label' => '1 compétence', 'value' => 1],
                                ['code' => '2', 'label' => '2 compétences', 'value' => 2],
                                ['code' => '3', 'label' => '3 avec exemples', 'value' => 3],
                            ],
                        ],
                    ],
                ],

                /*
                 * C. Recherche d'emploi
                 */
                [
                    'code' => 'C',
                    'title' => 'C. Recherche d’emploi',
                    'description' => 'Évaluation des démarches déjà entreprises pour accéder à un emploi.',
                    'questions' => [
                        [
                            'code' => '2A-C1',
                            'label' => 'Avez-vous un CV à jour ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'value' => 0],
                                ['code' => '1', 'label' => 'Oui, plus d’un an', 'value' => 1],
                                ['code' => '2', 'label' => 'Récent, non relu', 'value' => 2],
                                ['code' => '3', 'label' => 'Récent et relu', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-C2',
                            'label' => 'Combien de candidatures avez-vous envoyées ces 3 derniers mois ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Aucune', 'value' => 0],
                                ['code' => '1', 'label' => '1 à 2', 'value' => 1],
                                ['code' => '2', 'label' => '3 à 9', 'value' => 2],
                                ['code' => '3', 'label' => '10 ou plus', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-C3',
                            'label' => 'Avez-vous déjà passé un entretien d’embauche ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Jamais', 'value' => 0],
                                ['code' => '1', 'label' => 'Une fois, sans préparation', 'value' => 1],
                                ['code' => '2', 'label' => 'Plusieurs fois', 'value' => 2],
                                ['code' => '3', 'label' => 'Oui, et j’ai été retenu', 'value' => 3],
                            ],
                        ],
                    ],
                ],

                /*
                 * D. Conditions
                 */
                [
                    'code' => 'D',
                    'title' => 'D. Conditions',
                    'description' => 'Évaluation des conditions pratiques et de la disponibilité pour accéder à un emploi.',
                    'questions' => [
                        [
                            'code' => '2A-D1',
                            'label' => 'Pouvez-vous vous déplacer pour travailler ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'value' => 0],
                                ['code' => '1', 'label' => 'Dans ma commune', 'value' => 1],
                                ['code' => '2', 'label' => 'Dans le département', 'value' => 2],
                                ['code' => '3', 'label' => 'Partout', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-D2',
                            'label' => 'Quand pourriez-vous commencer ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Pas avant 6 mois', 'value' => 0],
                                ['code' => '1', 'label' => 'Dans 3 à 6 mois', 'value' => 1],
                                ['code' => '2', 'label' => 'Dans 1 à 3 mois', 'value' => 2],
                                ['code' => '3', 'label' => 'Immédiatement', 'value' => 3],
                            ],
                        ],
                        [
                            'code' => '2A-D3',
                            'label' => 'Pouvez-vous être joint facilement ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => true,
                            'options' => [
                                ['code' => '0', 'label' => 'Non', 'value' => 0],
                                ['code' => '1', 'label' => 'Numéro partagé', 'value' => 1],
                                ['code' => '2', 'label' => 'Numéro personnel sans WhatsApp', 'value' => 2],
                                ['code' => '3', 'label' => 'Numéro personnel avec WhatsApp', 'value' => 3],
                            ],
                        ],
                    ],
                ],

                /*
                 * E. Informations complémentaires
                 */
                [
                    'code' => 'E',
                    'title' => 'E. Informations complémentaires',
                    'description' => 'Informations sur les difficultés rencontrées, les besoins d’appui et les disponibilités du bénéficiaire.',
                    'questions' => [
                        [
                            'code' => '2A-Q13',
                            'label' => 'Quelle est votre principale difficulté actuellement ?',
                            'type' => 'single_choice',
                            'required' => true,
                            'score_enabled' => false,
                            'metadata' => [
                                'allow_other' => true,
                            ],
                            'options' => [
                                ['code' => 'choisir_metier', 'label' => 'Je ne sais pas quel métier choisir'],
                                ['code' => 'offres', 'label' => 'Je ne trouve pas d’offres'],
                                ['code' => 'candidatures', 'label' => 'Mes candidatures n’aboutissent pas'],
                                ['code' => 'formation', 'label' => 'Il me manque une formation ou un diplôme'],
                                ['code' => 'deplacement', 'label' => 'Pas de moyen de déplacement'],
                                ['code' => 'autre', 'label' => 'Autre'],
                            ],
                        ],
                        [
                            'code' => '2A-Q14',
                            'label' => 'Quel type d’appui souhaitez-vous recevoir ?',
                            'type' => 'multiple_choice',
                            'required' => true,
                            'score_enabled' => false,
                            'max_selections' => null,
                            'options' => [
                                ['code' => 'choisir_metier', 'label' => 'M’aider à choisir un métier'],
                                ['code' => 'cv_entretiens', 'label' => 'M’aider à préparer mon CV et mes entretiens'],
                                ['code' => 'mise_en_relation', 'label' => 'Être mis en relation avec des employeurs'],
                                ['code' => 'formation_complementaire', 'label' => 'Bénéficier d’une formation complémentaire'],
                            ],
                        ],
                        [
                            'code' => '2A-Q15',
                            'label' => 'Quelles sont vos disponibilités ?',
                            'type' => 'multiple_choice',
                            'required' => true,
                            'score_enabled' => false,
                            'max_selections' => null,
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
             * questions et options.
             */
            foreach ($sections as $sectionIndex => $sectionData) {

                $section = QuestionnaireSection::updateOrCreate(
                    [
                        'questionnaire_version_id' => $version->id,
                        'code' => $sectionData['code'],
                    ],
                    [
                        'title' => $sectionData['title'],
                        'description' => $sectionData['description'],
                        'sort_order' => $sectionIndex + 1,
                    ]
                );

                foreach ($sectionData['questions'] as $questionIndex => $questionData) {

                    $type = $questionData['type'];
                    $metadata = $questionData['metadata'] ?? [];

                    /*
                     * Métadonnées nécessaires aux questions
                     * à choix multiples.
                     */
                    if ($type === 'multiple_choice') {
                        $metadata = array_merge(
                            $metadata,
                            [
                                'selection' => 'multiple',
                                'max_selections' => $questionData['max_selections'] ?? null,
                            ]
                        );
                    }

                    /*
                     * Métadonnées des questions notées.
                     */
                    if ($questionData['score_enabled']) {
                        $metadata = array_merge(
                            $metadata,
                            [
                                'scale_min' => 0,
                                'scale_max' => 3,
                            ]
                        );
                    }

                    $question = Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $questionData['code'],
                        ],
                        [
                            'label' => $questionData['label'],
                            'description' => $questionData['description'] ?? null,
                            'question_type' => $type,
                            'is_required' => $questionData['required'] ?? false,
                            'score_enabled' => $questionData['score_enabled'] ?? false,
                            'sort_order' => $questionIndex + 1,
                            'validation_rules' => $questionData['validation_rules'] ?? null,
                            'metadata' => !empty($metadata) ? $metadata : null,
                        ]
                    );

                    /*
                     * Création ou mise à jour des options.
                     */
                    foreach ($questionData['options'] ?? [] as $optionIndex => $optionData) {

                        QuestionOption::updateOrCreate(
                            [
                                'question_id' => $question->id,
                                'code' => $optionData['code'],
                            ],
                            [
                                'label' => $optionData['label'],
                                'numeric_value' => $optionData['value'] ?? null,
                                'sort_order' => $optionIndex + 1,
                                'metadata' => $optionData['metadata'] ?? null,
                            ]
                        );
                    }
                }
            }

            /*
             * 4. Règles d'interprétation du score global.
             *
             * 12 questions notées.
             * Chaque question vaut de 0 à 3 points.
             * Score minimum : 0.
             * Score maximum : 36.
             */
            $resultRules = [
                [
                    'code' => 'professional_readiness_to_strengthen',
                    'min_score' => 0,
                    'max_score' => 11,
                    'label' => 'Préparation à renforcer',
                    'description' => 'Le bénéficiaire présente plusieurs besoins à renforcer avant de pouvoir accéder efficacement à un emploi. Un accompagnement de base est recommandé pour clarifier son projet professionnel, identifier ses compétences et structurer ses démarches.',
                    'priority' => 1,
                ],
                [
                    'code' => 'professional_readiness_in_progress',
                    'min_score' => 12,
                    'max_score' => 20,
                    'label' => 'Préparation en construction',
                    'description' => 'Le bénéficiaire dispose de quelques acquis, mais plusieurs éléments de préparation restent à consolider. Un accompagnement ciblé permettra de renforcer son profil et ses démarches de recherche d’emploi.',
                    'priority' => 2,
                ],
                [
                    'code' => 'professional_profile_prepared',
                    'min_score' => 21,
                    'max_score' => 28,
                    'label' => 'Profil relativement préparé',
                    'description' => 'Le bénéficiaire présente un niveau de préparation satisfaisant. Un accompagnement complémentaire peut l’aider à améliorer ses candidatures, valoriser ses compétences et accéder aux opportunités professionnelles.',
                    'priority' => 3,
                ],
                [
                    'code' => 'professional_profile_well_prepared',
                    'min_score' => 29,
                    'max_score' => 36,
                    'label' => 'Profil bien préparé',
                    'description' => 'Le bénéficiaire présente un bon niveau de préparation à l’insertion professionnelle. L’accompagnement peut prioritairement porter sur la mise en relation avec les employeurs et l’accès aux opportunités.',
                    'priority' => 4,
                ],
            ];

            foreach ($resultRules as $rule) {
                ResultRule::updateOrCreate(
                    [
                        'questionnaire_version_id' => $version->id,
                        'score_key' => 'insertion_professionnelle_2a_total',
                        'result_code' => $rule['code'],
                    ],
                    [
                        'min_score' => $rule['min_score'],
                        'max_score' => $rule['max_score'],
                        'result_label' => $rule['label'],
                        'description' => $rule['description'],
                        'action' => 'display_result',
                        'target_journey_type' => null,
                        'priority' => $rule['priority'],
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}
