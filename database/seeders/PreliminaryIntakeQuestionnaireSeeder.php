<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSection;
use App\Models\QuestionnaireVersion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreliminaryIntakeQuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $questionnaire = Questionnaire::updateOrCreate(
                ['code' => 'preliminary_intake'],
                [
                    'name' => 'Questionnaire préliminaire',
                    'description' => 'Questionnaire initial de recueil des besoins et de préparation du rendez-vous avec un conseiller GEL Sud Bénin.',
                    'status' => 'active',
                ]
            );

            $version = QuestionnaireVersion::updateOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du questionnaire préliminaire.',
                    'status' => 'active',
                    'published_at' => now(),
                ]
            );

            $sections = [
                [
                    'code' => 'PRE_PROFILE',
                    'title' => 'Votre situation',
                    'description' => 'Quelques informations pour mieux comprendre votre situation.',
                    'sort_order' => 1,
                    'questions' => [
                        [
                            'code' => 'PRE_SITUATION',
                            'label' => 'Quelle est votre situation actuelle ?',
                            'description' => 'Sélectionnez la situation qui vous correspond le mieux.',
                            'question_type' => 'single_choice',
                            'is_required' => true,
                            'options' => [
                                ['code' => 'job_seeker', 'label' => 'Je recherche un emploi'],
                                ['code' => 'employee', 'label' => 'Je suis salarié(e)'],
                                ['code' => 'student', 'label' => 'Je suis étudiant(e) ou en formation'],
                                ['code' => 'project_holder', 'label' => 'Je souhaite créer une entreprise'],
                                ['code' => 'business_owner', 'label' => 'Je possède déjà une entreprise'],
                                ['code' => 'other', 'label' => 'Autre situation'],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'PRE_NEEDS',
                    'title' => 'Vos besoins',
                    'description' => 'Précisez les raisons de votre démarche.',
                    'sort_order' => 2,
                    'questions' => [
                        [
                            'code' => 'PRE_NEED',
                            'label' => 'Quel est le motif principal de votre démarche ?',
                            'description' => 'Vous pouvez sélectionner plusieurs réponses.',
                            'question_type' => 'multiple_choice',
                            'is_required' => true,
                            'options' => [
                                ['code' => 'employment', 'label' => 'Recherche d’emploi'],
                                ['code' => 'training', 'label' => 'Formation ou renforcement de compétences'],
                                ['code' => 'business_creation', 'label' => 'Création d’entreprise'],
                                ['code' => 'business_development', 'label' => 'Développement de mon entreprise'],
                                ['code' => 'business_management', 'label' => 'Amélioration de la gestion de mon entreprise'],
                                ['code' => 'professional_guidance', 'label' => 'Orientation professionnelle'],
                                ['code' => 'other', 'label' => 'Autre besoin'],
                            ],
                        ],
                        [
                            'code' => 'PRE_DESCRIPTION',
                            'label' => 'Pouvez-vous décrire brièvement votre besoin ou votre projet ?',
                            'description' => 'Présentez votre situation et les principales difficultés rencontrées, si nécessaire.',
                            'question_type' => 'textarea',
                            'is_required' => true,
                            'options' => [],
                        ],
                    ],
                ],
                [
                    'code' => 'PRE_EXPECTATIONS',
                    'title' => 'Vos attentes',
                    'description' => 'Aidez-nous à préparer votre premier échange avec un conseiller.',
                    'sort_order' => 3,
                    'questions' => [
                        [
                            'code' => 'PRE_EXPECTATIONS',
                            'label' => 'Qu’attendez-vous de GEL Sud Bénin ?',
                            'description' => 'Expliquez ce que vous souhaitez obtenir grâce à cet accompagnement.',
                            'question_type' => 'textarea',
                            'is_required' => true,
                            'options' => [],
                        ],
                    ],
                ],
            ];

            foreach ($sections as $sectionData) {

                $questions = $sectionData['questions'];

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

                foreach ($questions as $questionData) {

                    $options = $questionData['options'];

                    $question = Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $questionData['code'],
                        ],
                        [
                            'label' => $questionData['label'],
                            'description' => $questionData['description'],
                            'question_type' => $questionData['question_type'],
                            'is_required' => $questionData['is_required'],
                            'score_enabled' => false,
                            'sort_order' => 1,
                        ]
                    );

                    foreach ($options as $index => $optionData) {

                        QuestionOption::updateOrCreate(
                            [
                                'question_id' => $question->id,
                                'code' => $optionData['code'],
                            ],
                            [
                                'label' => $optionData['label'],
                                'numeric_value' => null,
                                'sort_order' => $index + 1,
                            ]
                        );
                    }
                }
            }
        });
    }
}
