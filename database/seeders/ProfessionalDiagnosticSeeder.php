<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSection;
use App\Models\QuestionnaireVersion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfessionalDiagnosticSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            /*
             * 1. Questionnaire et version initiale.
             */
            $questionnaire = Questionnaire::firstOrCreate(
                ['code' => 'professional_diagnostic'],
                [
                    'name' => 'Formulaire de Diagnostic Professionnel',
                    'description' => 'Évaluation du profil, des compétences, des expériences et des besoins d’accompagnement professionnel.',
                    'status' => 'draft',
                ]
            );

            $version = QuestionnaireVersion::firstOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du formulaire de Diagnostic Professionnel.',
                    'status' => 'draft',
                ]
            );

            /*
             * 2. Départements et communes du Bénin.
             */
            $departments = [
                'alibori' => [
                    'label' => 'Alibori',
                    'communes' => [
                        'banikoara' => 'Banikoara',
                        'gogounou' => 'Gogounou',
                        'kandi' => 'Kandi',
                        'karimama' => 'Karimama',
                        'malanville' => 'Malanville',
                        'segbana' => 'Ségbana',
                    ],
                ],
                'atacora' => [
                    'label' => 'Atacora',
                    'communes' => [
                        'boukoumbe' => 'Boukoumbé',
                        'cobly' => 'Cobly',
                        'kerou' => 'Kérou',
                        'kouande' => 'Kouandé',
                        'materi' => 'Matéri',
                        'natitingou' => 'Natitingou',
                        'pehunco' => 'Péhunco',
                        'tanguiéta' => 'Tanguiéta',
                        'toucountouna' => 'Toucountouna',
                    ],
                ],
                'atlantique' => [
                    'label' => 'Atlantique',
                    'communes' => [
                        'abomey_calavi' => 'Abomey-Calavi',
                        'allada' => 'Allada',
                        'kpomasse' => 'Kpomassè',
                        'ouidah' => 'Ouidah',
                        'so_ava' => 'So-Ava',
                        'toffo' => 'Toffo',
                        'tori_bossito' => 'Tori-Bossito',
                        'ze' => 'Zè',
                    ],
                ],
                'borgou' => [
                    'label' => 'Borgou',
                    'communes' => [
                        'bembereke' => 'Bembèrèkè',
                        'kalale' => 'Kalalé',
                        'n_dali' => 'N’Dali',
                        'nikki' => 'Nikki',
                        'parakou' => 'Parakou',
                        'perere' => 'Pèrèrè',
                        'sinende' => 'Sinendé',
                        'tchaourou' => 'Tchaourou',
                    ],
                ],
                'collines' => [
                    'label' => 'Collines',
                    'communes' => [
                        'bante' => 'Bantè',
                        'dassa_zoume' => 'Dassa-Zoumè',
                        'glazoue' => 'Glazoué',
                        'ouesse' => 'Ouèssè',
                        'savalou' => 'Savalou',
                        'save' => 'Savè',
                    ],
                ],
                'couffo' => [
                    'label' => 'Couffo',
                    'communes' => [
                        'aplahoue' => 'Aplahoué',
                        'djakotomey' => 'Djakotomey',
                        'dogbo' => 'Dogbo',
                        'klouekanme' => 'Klouékanmè',
                        'lalo' => 'Lalo',
                        'toviklin' => 'Toviklin',
                    ],
                ],
                'donga' => [
                    'label' => 'Donga',
                    'communes' => [
                        'bassila' => 'Bassila',
                        'copargo' => 'Copargo',
                        'djougou' => 'Djougou',
                        'ouake' => 'Ouaké',
                    ],
                ],
                'littoral' => [
                    'label' => 'Littoral',
                    'communes' => [
                        'cotonou' => 'Cotonou',
                    ],
                ],
                'mono' => [
                    'label' => 'Mono',
                    'communes' => [
                        'athieme' => 'Athiémé',
                        'bopa' => 'Bopa',
                        'come' => 'Comè',
                        'grand_popo' => 'Grand-Popo',
                        'houeyogbe' => 'Houéyogbé',
                        'lokossa' => 'Lokossa',
                    ],
                ],
                'oueme' => [
                    'label' => 'Ouémé',
                    'communes' => [
                        'adjarra' => 'Adjarra',
                        'adjohoun' => 'Adjohoun',
                        'aguegues' => 'Aguégués',
                        'akpro_misserete' => 'Akpro-Missérété',
                        'avrankou' => 'Avrankou',
                        'bonou' => 'Bonou',
                        'dangbo' => 'Dangbo',
                        'porto_novo' => 'Porto-Novo',
                        'seme_kpodji' => 'Sèmè-Kpodji',
                    ],
                ],
                'plateau' => [
                    'label' => 'Plateau',
                    'communes' => [
                        'adja_ouere' => 'Adja-Ouèrè',
                        'ifangni' => 'Ifangni',
                        'ketou' => 'Kétou',
                        'pobe' => 'Pobè',
                        'sakete' => 'Sakété',
                    ],
                ],
                'zou' => [
                    'label' => 'Zou',
                    'communes' => [
                        'abomey' => 'Abomey',
                        'agbangnizoun' => 'Agbangnizoun',
                        'bohicon' => 'Bohicon',
                        'cove' => 'Covè',
                        'djidja' => 'Djidja',
                        'ouinhi' => 'Ouinhi',
                        'zagnanado' => 'Zagnanado',
                        'za_kpota' => 'Za-Kpota',
                        'zogbodomey' => 'Zogbodomey',
                    ],
                ],
            ];

            /*
             * 3. Options des départements.
             */
            $departmentOptions = [];

            foreach ($departments as $code => $department) {
                $departmentOptions[] = [
                    'code' => $code,
                    'label' => $department['label'],
                ];
            }

            /*
             * 4. Définition des sections et questions.
             *
             * Les sections 1 à 4 correspondent à l'étape 1.
             * La section 5 correspond à l'étape 2.
             */
            $sections = [
                [
                    'code' => 'P1',
                    'title' => 'Informations générales et état civil',
                    'questions' => [
                        [
                            'code' => 'PRO_1_1',
                            'label' => 'Nom',
                            'type' => 'text',
                            'required' => true,
                        ],
                        [
                            'code' => 'PRO_1_2',
                            'label' => 'Prénoms',
                            'type' => 'text',
                            'required' => true,
                        ],
                        [
                            'code' => 'PRO_1_3',
                            'label' => 'Date de naissance',
                            'type' => 'date',
                        ],
                        [
                            'code' => 'PRO_1_4',
                            'label' => 'Sexe',
                            'type' => 'single_choice',
                            'options' => [
                                ['code' => 'masculin', 'label' => 'Masculin'],
                                ['code' => 'feminin', 'label' => 'Féminin'],
                            ],
                        ],
                        [
                            'code' => 'PRO_1_5',
                            'label' => 'Téléphone (WhatsApp)',
                            'type' => 'text',
                            'required' => true,
                        ],
                        [
                            'code' => 'PRO_1_6',
                            'label' => 'Adresse e-mail',
                            'type' => 'text',
                            'validation_rules' => ['email', 'max:255'],
                        ],
                        [
                            'code' => 'PRO_1_7_DEPARTMENT',
                            'label' => 'Département de résidence',
                            'type' => 'single_choice',
                            'options' => $departmentOptions,
                        ],
                        [
                            'code' => 'PRO_1_7_COMMUNE',
                            'label' => 'Commune de résidence',
                            'type' => 'single_choice',
                            'options' => [],
                            'metadata' => [
                                'depends_on' => 'PRO_1_7_DEPARTMENT',
                                'filter_by' => 'department',
                            ],
                        ],
                        [
                            'code' => 'PRO_1_8',
                            'label' => 'Situation matrimoniale',
                            'type' => 'single_choice',
                            'options' => [
                                ['code' => 'celibataire', 'label' => 'Célibataire'],
                                ['code' => 'marie', 'label' => 'Marié(e)'],
                                ['code' => 'en_couple', 'label' => 'En couple'],
                                ['code' => 'autre', 'label' => 'Autre (à préciser)'],
                            ],
                        ],
                        [
                            'code' => 'PRO_1_9',
                            'label' => 'Personnes à charge',
                            'type' => 'number',
                            'validation_rules' => ['integer', 'min:0'],
                        ],
                    ],
                ],
                [
                    'code' => 'P2',
                    'title' => 'Parcours de formation et niveau académique',
                    'questions' => [
                        [
                            'code' => 'PRO_2_1',
                            'label' => 'Plus haut niveau d’instruction atteint',
                            'type' => 'single_choice',
                            'options' => [
                                ['code' => 'aucun', 'label' => 'Aucun / Alphabétisé'],
                                ['code' => 'primaire', 'label' => 'Primaire'],
                                ['code' => 'secondaire', 'label' => 'Secondaire'],
                                ['code' => 'licence', 'label' => 'Licence'],
                                ['code' => 'master_doctorat', 'label' => 'Master / Doctorat'],
                                ['code' => 'autre', 'label' => 'Autre (à préciser)'],
                            ],
                        ],
                        [
                            'code' => 'PRO_2_2',
                            'label' => 'Domaine d’étude / Spécialité',
                            'type' => 'text',
                        ],
                        [
                            'code' => 'PRO_2_3',
                            'label' => 'Formations pratiques ou attestations professionnelles déjà suivies',
                            'type' => 'textarea',
                            'validation_rules' => ['max:2000'],
                        ],
                        [
                            'code' => 'PRO_2_4',
                            'label' => 'Maîtrise des outils numériques',
                            'type' => 'single_choice',
                            'options' => [
                                [
                                    'code' => 'aucun',
                                    'label' => 'Pas d’utilisation d’outils numériques',
                                ],
                                [
                                    'code' => 'smartphone',
                                    'label' => 'Smartphone uniquement (WhatsApp, réseaux sociaux)',
                                ],
                                [
                                    'code' => 'bureautique',
                                    'label' => 'Bonne maîtrise bureautique (Excel, Word, Email, outils web)',
                                ],
                                [
                                    'code' => 'autre',
                                    'label' => 'Autre (à préciser)',
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'P3',
                    'title' => 'Bilan personnel et facteurs de disponibilité',
                    'questions' => [
                        [
                            'code' => 'PRO_3_1',
                            'label' => 'Situation professionnelle actuelle',
                            'type' => 'single_choice',
                            'options' => [
                                [
                                    'code' => 'chomage_longue_duree',
                                    'label' => 'Sans emploi depuis plus de 6 mois (Chômage de longue durée)',
                                ],
                                [
                                    'code' => 'emploi_precaire',
                                    'label' => 'En emploi précaire / Petits métiers informels',
                                ],
                                [
                                    'code' => 'etudiant',
                                    'label' => 'Étudiant / En fin de formation',
                                ],
                                [
                                    'code' => 'reconversion',
                                    'label' => 'En reconversion professionnelle',
                                ],
                                [
                                    'code' => 'autre',
                                    'label' => 'Autre (à préciser)',
                                ],
                            ],
                        ],
                        [
                            'code' => 'PRO_3_2',
                            'label' => 'Disponibilité pour suivre un accompagnement ou une formation',
                            'type' => 'single_choice',
                            'options' => [
                                [
                                    'code' => 'immediate_temps_plein',
                                    'label' => 'Immédiate et à temps plein',
                                ],
                                [
                                    'code' => 'temps_partiel',
                                    'label' => 'À temps partiel',
                                ],
                            ],
                        ],
                        [
                            'code' => 'PRO_3_3',
                            'label' => 'Contraintes majeures pouvant freiner votre insertion',
                            'type' => 'multiple_choice',
                            'options' => [
                                ['code' => 'mobilite', 'label' => 'Mobilité / Transport'],
                                ['code' => 'charge_familiale', 'label' => 'Charge familiale ou garde d’enfants'],
                                ['code' => 'sante_handicap', 'label' => 'Problème de santé / Handicap'],
                                ['code' => 'aucune', 'label' => 'Aucune contrainte majeure'],
                                ['code' => 'autre', 'label' => 'Autre (à préciser)'],
                            ],
                        ],
                        [
                            'code' => 'PRO_3_4',
                            'label' => 'Atouts personnels majeurs (3 maximum)',
                            'type' => 'multiple_choice',
                            'max_selections' => 3,
                            'options' => [
                                ['code' => 'motivation', 'label' => 'Motivation et envie d’apprendre'],
                                ['code' => 'ponctualite', 'label' => 'Ponctualité et discipline'],
                                ['code' => 'esprit_equipe', 'label' => 'Esprit d’équipe et bon contact humain'],
                                ['code' => 'adaptation', 'label' => 'Capacité d’adaptation'],
                                ['code' => 'organisation', 'label' => 'Organisation et rigueur'],
                                ['code' => 'autre', 'label' => 'Autre (à préciser)'],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'P4',
                    'title' => 'Bilan des expériences et compétences métiers',
                    'questions' => [
                        [
                            'code' => 'PRO_4_1',
                            'label' => 'Résumé des principales expériences professionnelles / stages réalisés',
                            'type' => 'textarea',
                            'validation_rules' => ['max:2000'],
                        ],
                        [
                            'code' => 'PRO_4_2',
                            'label' => 'Principales compétences pratiques acquises sur le terrain',
                            'type' => 'textarea',
                            'validation_rules' => ['max:2000'],
                        ],
                        [
                            'code' => 'PRO_4_3',
                            'label' => 'Possédez-vous un CV à jour ?',
                            'type' => 'single_choice',
                            'options' => [
                                [
                                    'code' => 'oui',
                                    'label' => 'Oui',
                                    'metadata' => ['show_cv_upload' => true],
                                ],
                                [
                                    'code' => 'non',
                                    'label' => 'Non, besoin d’aide pour le rédiger / structurer',
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'code' => 'P5',
                    'title' => 'Orientation, besoins et projet professionnel',
                    'questions' => [
                        [
                            'code' => 'PRO_5_1',
                            'label' => 'Quel est votre objectif principal d’insertion ?',
                            'type' => 'single_choice',
                            'options' => [
                                [
                                    'code' => 'emploi_salarie',
                                    'label' => 'Trouver rapidement un emploi salarié',
                                ],
                                [
                                    'code' => 'formation_qualifiante',
                                    'label' => 'Acquérir un métier / faire une formation qualifiante',
                                ],
                                [
                                    'code' => 'renforcement_avant_entreprise',
                                    'label' => 'Mettre à niveau mes compétences de base avant de relancer un projet d’entreprise',
                                ],
                                [
                                    'code' => 'autre',
                                    'label' => 'Autre (à préciser)',
                                ],
                            ],
                        ],
                        [
                            'code' => 'PRO_5_2',
                            'label' => 'Quels sont vos domaines professionnels d’intérêt prioritaire ?',
                            'type' => 'textarea',
                            'validation_rules' => ['max:2000'],
                            'description' => 'Exemples : Agroalimentaire, Commerce/Vente, Administration/Gestion, Métiers de l’artisanat, Numérique, etc.',
                        ],
                        [
                            'code' => 'PRO_5_3',
                            'label' => 'Quels sont vos besoins prioritaires en renforcement de capacités ? (3 maximum)',
                            'type' => 'multiple_choice',
                            'max_selections' => 3,
                            'options' => [
                                [
                                    'code' => 'recherche_emploi',
                                    'label' => 'Techniques de recherche d’emploi (CV, lettre, entretien)',
                                ],
                                [
                                    'code' => 'confiance_life_skills',
                                    'label' => 'Confiance en soi et life skills',
                                ],
                                [
                                    'code' => 'bureautique_numerique',
                                    'label' => 'Bureautique et numérique',
                                ],
                                [
                                    'code' => 'gestion_temps',
                                    'label' => 'Gestion du temps et organisation du travail',
                                ],
                                [
                                    'code' => 'formation_technique',
                                    'label' => 'Formation technique métier',
                                ],
                                [
                                    'code' => 'education_financiere',
                                    'label' => 'Gestion financière personnelle et éducation financière',
                                ],
                                [
                                    'code' => 'autre',
                                    'label' => 'Autre (à préciser)',
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            /*
             * 5. Création ou mise à jour des sections,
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
                        'description' => $sectionIndex === 4
                            ? 'Étape 2 : Besoins et projet professionnel.'
                            : 'Étape 1 : Bilan des compétences.',
                        'sort_order' => $sectionIndex + 1,
                    ]
                );

                foreach ($sectionData['questions'] as $questionIndex => $questionData) {
                    $type = $questionData['type'];
                    $options = $questionData['options'] ?? [];

                    $metadata = $questionData['metadata'] ?? null;

                    if ($type === 'multiple_choice') {
                        $metadata = array_merge(
                            $metadata ?? [],
                            [
                                'selection' => 'multiple',
                                'max_selections' => $questionData['max_selections'] ?? null,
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
                            'score_enabled' => false,
                            'sort_order' => $questionIndex + 1,
                            'validation_rules' => $questionData['validation_rules'] ?? null,
                            'metadata' => $metadata,
                        ]
                    );

                    foreach ($options as $optionIndex => $optionData) {
                        QuestionOption::updateOrCreate(
                            [
                                'question_id' => $question->id,
                                'code' => $optionData['code'],
                            ],
                            [
                                'label' => $optionData['label'],
                                'numeric_value' => null,
                                'sort_order' => $optionIndex + 1,
                                'metadata' => $optionData['metadata'] ?? null,
                            ]
                        );
                    }

                    /*
                     * Les communes sont associées à leur département
                     * dans les métadonnées de chaque option.
                     */
                    if ($questionData['code'] === 'PRO_1_7_COMMUNE') {
                        $communeIndex = 0;

                        foreach ($departments as $departmentCode => $department) {
                            foreach ($department['communes'] as $communeCode => $communeLabel) {
                                $communeIndex++;

                                QuestionOption::updateOrCreate(
                                    [
                                        'question_id' => $question->id,
                                        'code' => $communeCode,
                                    ],
                                    [
                                        'label' => $communeLabel,
                                        'numeric_value' => null,
                                        'sort_order' => $communeIndex,
                                        'metadata' => [
                                            'department' => $departmentCode,
                                        ],
                                    ]
                                );
                            }
                        }
                    }
                }
            }
        });
    }
}
