<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSection;
use App\Models\QuestionnaireVersion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrientationQuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            // 1. Questionnaire
            $questionnaire = Questionnaire::updateOrCreate(
                ['code' => 'orientation'],
                [
                    'name' => 'Questionnaire d’orientation',
                    'description' => 'Orientation du bénéficiaire vers le parcours adapté à sa situation.',
                    'status' => 'active',
                ]
            );

            // 2. Version active
            $version = QuestionnaireVersion::updateOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du questionnaire d’orientation.',
                    'status' => 'active',
                    'published_at' => now(),
                ]
            );

            // 3. Section
            $section = QuestionnaireSection::updateOrCreate(
                [
                    'questionnaire_version_id' => $version->id,
                    'code' => 'orientation_initiale',
                ],
                [
                    'title' => 'Votre situation',
                    'description' => 'Quelques questions pour identifier le parcours adapté.',
                    'sort_order' => 1,
                ]
            );

            // 4. Questions et options
            $questions = [
                [
                    'code' => 'ORI_SITUATION',
                    'label' => 'Quelle est votre situation principale aujourd’hui ?',
                    'description' => null,
                    'sort_order' => 1,
                    'options' => [
                        [
                            'code' => 'emploi_formation',
                            'label' => 'Je recherche un emploi ou une formation.',
                        ],
                        [
                            'code' => 'creation',
                            'label' => 'Je souhaite créer une entreprise.',
                        ],
                        [
                            'code' => 'entreprise_activite',
                            'label' => 'Je dirige déjà une entreprise ou une activité.',
                        ],
                    ],
                ],
                [
                    'code' => 'ORI_PROJECT_STAGE',
                    'label' => 'Où en êtes-vous dans votre projet entrepreneurial ?',
                    'description' => null,
                    'sort_order' => 2,
                    'options' => [
                        [
                            'code' => 'idee',
                            'label' => 'J’ai une idée ou un projet, mais je n’ai pas encore démarré.',
                        ],
                        [
                            'code' => 'entreprise_creee',
                            'label' => 'Mon entreprise est déjà créée et j’exerce une activité commerciale.',
                        ],
                    ],
                ],
                [
                    'code' => 'ORI_ACTIVITY_DURATION',
                    'label' => 'Depuis combien de temps exercez-vous votre activité ?',
                    'description' => null,
                    'sort_order' => 3,
                    'options' => [
                        [
                            'code' => 'moins_3_ans',
                            'label' => 'Moins de 3 ans.',
                        ],
                        [
                            'code' => 'informelle',
                            'label' => 'Mon activité est encore informelle.',
                        ],
                        [
                            'code' => 'demarrage_recent',
                            'label' => 'Je viens de démarrer mon activité.',
                        ],
                        [
                            'code' => 'plus_3_ans',
                            'label' => 'Plus de 3 ans, avec une activité continue et des ventes régulières.',
                        ],
                    ],
                ],
            ];

            foreach ($questions as $questionData) {
                $optionsData = $questionData['options'];

                $question = Question::updateOrCreate(
                    [
                        'section_id' => $section->id,
                        'code' => $questionData['code'],
                    ],
                    [
                        'label' => $questionData['label'],
                        'description' => $questionData['description'],
                        'question_type' => 'single_choice',
                        'is_required' => true,
                        'score_enabled' => false,
                        'sort_order' => $questionData['sort_order'],
                        'validation_rules' => null,
                        'metadata' => null,
                    ]
                );

                foreach ($optionsData as $index => $optionData) {
                    QuestionOption::updateOrCreate(
                        [
                            'question_id' => $question->id,
                            'code' => $optionData['code'],
                        ],
                        [
                            'label' => $optionData['label'],
                            'numeric_value' => null,
                            'sort_order' => $index + 1,
                            'metadata' => null,
                        ]
                    );
                }
            }
        });

        $this->command?->info(
            'Questionnaire d’orientation : questions et options enregistrées.'
        );
    }
}
