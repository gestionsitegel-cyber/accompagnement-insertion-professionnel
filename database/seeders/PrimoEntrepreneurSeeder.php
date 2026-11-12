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

class PrimoEntrepreneurSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            /*
             * 1. Questionnaire et version
             */
            $questionnaire = Questionnaire::firstOrCreate(
                ['code' => 'primo_entrepreneur'],
                [
                    'name' => 'L’ENTREPRENEUR(e) ET SON PROFIL',
                    'description' => 'Questionnaire de diagnostic du profil entrepreneurial.',
                    'status' => 'draft',
                ]
            );

            $version = QuestionnaireVersion::firstOrCreate(
                [
                    'questionnaire_id' => $questionnaire->id,
                    'version' => '1.0',
                ],
                [
                    'description' => 'Version initiale du questionnaire Primo-Entrepreneur.',
                    'status' => 'draft',
                ]
            );

            /*
             * 2. Sections et questions
             */
            $sections = [
                [
                    'code' => 'motivations',
                    'title' => 'PARTIE 1 : LES MOTIVATIONS',
                    'description' => 'Dans tous projets, lorsque se présentent des difficultés, c’est la motivation qui permet de les surmonter. Voyons d’où viennent les motivations.',
                    'sort_order' => 1,
                    'questions' => [
                        ['PE_MOT_01', 'Le besoin de réalisation', 'Sentez-vous le besoin de vous accomplir et d’exploiter votre potentiel.'],
                        ['PE_MOT_02', 'L’envie de relever des défis', 'Se fixer des objectifs, s’attaquer à des projets exigeants vous stimule.'],
                        ['PE_MOT_03', 'L’envie d’être son propre patron', 'Vous aimez influencer les autres, mobiliser les ressources, ne pas avoir à suivre les directives d’un patron.'],
                        ['PE_MOT_04', 'Le désir d’indépendance', 'Vous aimez décider vous-même de votre sort, agir à votre guise. Vous recherchez des situations laissant une grande marge de manœuvre.'],
                        ['PE_MOT_05', 'Un savoir-faire à mettre en valeur', 'Vous souhaitez mettre en valeur vos connaissances ou exploiter votre expérience acquise dans un domaine d’activité particulier.'],
                        ['PE_MOT_06', 'Une idée originale à concrétiser', 'Vous êtes persuadé que votre idée de projet d’affaires vous permettra de gagner votre vie ou d’améliorer votre situation.'],
                        ['PE_MOT_07', 'Des ressources financières disponibles', 'Vous souhaitez faire fructifier votre argent. Vous êtes motivé par le désir d’investir dans une entreprise rentable.'],
                    ],
                ],
                [
                    'code' => 'aptitudes',
                    'title' => 'PARTIE 2 : LES APTITUDES',
                    'description' => 'Comme futur-e entrepreneur-e vous rencontrerez des situations vous demandant une certaine aisance avec les aptitudes énumérées. Ce sont des compétences transversales souvent acquises au fil de vos expériences. Il n’y a pas de profil type, mais plusieurs études reconnaissent certaines aptitudes chez une grande majorité d’entrepreneurs-e-s.',
                    'sort_order' => 2,
                    'questions' => [
                        ['PE_APT_01', 'La confiance en soi et en son potentiel', 'Croyez-vous en ce que vous entreprenez ? Êtes-vous persuadé d’obtenir de bons résultats ? Avez-vous une vision positive de vous-même ?'],
                        ['PE_APT_02', 'La persévérance et la détermination', 'Êtes-vous du genre tenace ? Allez-vous au bout de ce que vous entreprenez ? Travailler de longues périodes ne vous fait pas reculer devant une tâche à accomplir ?'],
                        ['PE_APT_03', 'La solitude', 'Vous êtes à l’aise à faire cavalier seul au démarrage de votre entreprise ?'],
                        ['PE_APT_04', 'La tolérance au stress', 'Êtes-vous en mesure de supporter un niveau de stress élevé ou de travailler dans des conditions inhabituelles ?'],
                        ['PE_APT_05', 'La capacité de travail', 'Êtes-vous prêt à consacrer une bonne partie de votre temps à votre nouvelle entreprise ?'],
                        ['PE_APT_06', 'La capacité cognitive', 'Êtes-vous habile à dénouer des problèmes complexes, trouver des solutions en étant en mesure d’avoir une vision nette des résultats à atteindre ?'],
                        ['PE_APT_07', 'Le leadership', 'Vous avez une facilité à rallier les autres à vos projets. Vous avez une facilité à vous exprimer et à convaincre votre entourage.'],
                    ],
                ],
                [
                    'code' => 'attitudes',
                    'title' => 'PARTIE 3 : LES ATTITUDES',
                    'description' => 'Les attitudes d’une personne face aux enjeux importants d’une entreprise peuvent orienter celle-ci vers l’échec ou la réussite. Elles font souvent la différence, surtout en situation de crise. Les attitudes sont parfois influencées par les perceptions ; il est préférable de prendre du recul afin d’opter pour la bonne attitude et prendre la bonne décision.',
                    'sort_order' => 3,
                    'questions' => [
                        ['PE_ATT_01', 'La concurrence', 'Envisagez-vous la concurrence comme une occasion de vous dépasser ou comme un combat stratégique à livrer ?'],
                        ['PE_ATT_02', 'Le changement', 'Êtes-vous du genre à vous adapter facilement au changement ? Voyez-vous cela comme une occasion d’évoluer ?'],
                        ['PE_ATT_03', 'La chance et le destin', 'Croyez-vous que vos actions influencent les événements ? Croyez-vous que les efforts donnent des résultats proportionnels ?'],
                        ['PE_ATT_04', 'Le succès et l’échec', 'Êtes-vous en mesure de tirer une leçon d’un échec autant que d’un succès ? Est-ce que pour vous, un obstacle est une occasion de plus de faire vos preuves ?'],
                        ['PE_ATT_05', 'L’action et le temps', 'Êtes-vous en mesure de planifier vos actions en tenant compte du temps afin de faire les choses au bon moment ?'],
                        ['PE_ATT_06', 'Le risque', 'Êtes-vous à l’aise de devoir faire face au risque au sein de votre entreprise ? Avez-vous de la difficulté à prendre des risques calculés ?'],
                        ['PE_ATT_07', 'L’argent', 'Avez-vous un comportement réaliste face à l’argent, c’est-à-dire que vous êtes en mesure de garder la tête froide face aux entrées d’argent autant qu’aux dépenses imprévues ?'],
                    ],
                ],
                [
                    'code' => 'conditions_favorables',
                    'title' => 'PARTIE 4 : LES CONDITIONS FAVORABLES',
                    'description' => 'En plus de ce qui vous motive et des compétences que vous aurez à déployer, vous devrez jongler avec certaines variables qui influencent le démarrage et la progression d’une entreprise. Ce sont les conditions de réalisation. Pour certains, elles seront favorables ; pour d’autres, elles constitueront des obstacles à surmonter.',
                    'sort_order' => 4,
                    'questions' => [
                        ['PE_CON_01', 'Être compétent dans le domaine', 'Êtes-vous suffisamment compétent techniquement en lien avec les types de services ou produits que vous désirez commercialiser ?'],
                        ['PE_CON_02', 'Avoir un marché accessible', 'Y a-t-il encore de la place parmi la concurrence ou avez-vous des avantages sur vos concurrents ?'],
                        ['PE_CON_03', 'Assurer des ventes rapidement', 'Vos ventes des premiers mois sont-elles assurées par des clients que vous connaissez déjà ?'],
                        ['PE_CON_04', 'Avoir des alliés stratégiques', 'Connaissez-vous des personnes expérimentées qui pourraient vous aider dans l’exploitation de votre entreprise ?'],
                        ['PE_CON_05', 'Mise de fonds', 'Disposez-vous d’une mise de fonds ou d’une source de financement pour vous permettre de démarrer ?'],
                        ['PE_CON_06', 'Situation personnelle', 'Votre situation personnelle (famille, sociale et autre) vous permet-elle de vous lancer en affaires ?'],
                        ['PE_CON_07', 'Concordance', 'Avez-vous le profil correspondant à votre type d’entreprise ? Celle-ci respectera-t-elle vos valeurs ?'],
                    ],
                ],
            ];

            $options = [
                ['code' => '1', 'label' => 'Pas du tout', 'numeric_value' => 1],
                ['code' => '2', 'label' => 'Un peu', 'numeric_value' => 2],
                ['code' => '3', 'label' => 'Assez', 'numeric_value' => 3],
                ['code' => '4', 'label' => 'Beaucoup', 'numeric_value' => 4],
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
                    [$code, $label, $description] = $questionData;

                    $question = Question::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'code' => $code,
                        ],
                        [
                            'label' => $label,
                            'description' => $description,
                            'question_type' => 'single_choice',
                            'is_required' => true,
                            'score_enabled' => true,
                            'sort_order' => $index + 1,
                            'validation_rules' => null,
                            'metadata' => [
                                'scale_min' => 1,
                                'scale_max' => 4,
                            ],
                        ]
                    );

                    foreach ($options as $option) {
                        QuestionOption::updateOrCreate(
                            [
                                'question_id' => $question->id,
                                'code' => $option['code'],
                            ],
                            [
                                'label' => $option['label'],
                                'numeric_value' => $option['numeric_value'],
                                'sort_order' => $option['numeric_value'],
                                'metadata' => null,
                            ]
                        );
                    }
                }
            }

            /*
             * 3. Règles d'interprétation des résultats.
             *
             * Ces règles affichent une interprétation.
             * Elles ne pilotent pas encore la réorientation du parcours.
             */
            $results = [
                [
                    'score_key' => 'primo_entrepreneur_total',
                    'min_score' => 28,
                    'max_score' => 50,
                    'result_code' => 'interest',
                    'result_label' => 'Intérêt pour l’entrepreneuriat',
                    'description' => 'Vous portez un intérêt certain pour l’entrepreneuriat. Votre curiosité et vos motivations vous ont mené jusqu’à cette formation. Vous souhaitez en apprendre davantage et vous êtes au bon endroit. Tout s’apprend et dépend des efforts fournis pour atteindre les résultats souhaités. L’important est de demeurer aligné avec les motivations qui vous ont amené jusqu’à vous inscrire à cette formation.',
                    'priority' => 1,
                ],
                [
                    'score_key' => 'primo_entrepreneur_total',
                    'min_score' => 51,
                    'max_score' => 74,
                    'result_code' => 'development',
                    'result_label' => 'Aptitudes à consolider',
                    'description' => 'Il y a un moment que vous réfléchissez à devenir entrepreneur. Cependant, certaines de vos questions concernant les aptitudes et compétences qu’un entrepreneur doit maîtriser vous laissent douter de votre propre capacité à relever ce défi. Nous vous accompagnerons pour consolider vos acquis et en ajouter plusieurs autres. Le secret est d’y aller une étape à la fois.',
                    'priority' => 2,
                ],
                [
                    'score_key' => 'primo_entrepreneur_total',
                    'min_score' => 75,
                    'max_score' => 90,
                    'result_code' => 'solid_foundation',
                    'result_label' => 'Base solide d’expériences',
                    'description' => 'Vous possédez une base solide et diversifiée d’expériences en lien avec l’entrepreneuriat. Il sera intéressant de la faire fructifier afin d’acquérir les compétences spécifiques dont vous aurez besoin pour démarrer votre entreprise. Demeurez ouvert à la possibilité de vous retrouver là où vous ne vous y attendiez pas : cela peut arriver lorsqu’on entreprend une telle démarche.',
                    'priority' => 3,
                ],
                [
                    'score_key' => 'primo_entrepreneur_total',
                    'min_score' => 91,
                    'max_score' => 112,
                    'result_code' => 'advanced_profile',
                    'result_label' => 'Maîtrise avancée et potentiel de mentorat',
                    'description' => 'Soit que vous avez exercé tous les métiers, soit que vous n’en êtes pas à votre première expérience comme entrepreneur ! Une chose est certaine : vous aimez apprendre et maîtriser les fonctions qui vous sont confiées. Continuez à être curieux pour enrichir votre bagage. Nous vous invitons à maximiser chacune de vos expériences pour atteindre votre objectif de succès. Vous pourriez également, le moment venu, être un bon mentor en partageant vos expériences avec d’autres entrepreneurs.',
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
            'Questionnaire Primo-Entrepreneur : sections, questions, options et règles de résultats enregistrées.'
        );
    }
}
