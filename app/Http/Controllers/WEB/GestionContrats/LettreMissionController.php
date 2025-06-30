<?php

namespace App\Http\Controllers\WEB\GestionContrats;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cycle;
use App\Models\Ufr;
use App\Models\Programmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style\Paper;
use Carbon\Carbon;
use NumberToWords\NumberToWords;

class LettreMissionController extends Controller
{
    /**
     * Afficher la page de sélection d'enseignant pour lettre de mission
     */
    public function index()
    {
        $user = Auth::user();
        $ufr = $user->ufr;
        
        // Récupérer les enseignants selon le rôle de l'utilisateur
        $enseignants = getEnseignantsByUfr($user->ufr_id);
        
        // Ajouter des statistiques pour chaque enseignant
        $enseignants->each(function ($enseignant) {
            $enseignant->contrats_count = $enseignant->contrats()->count();
            $enseignant->programmations_count = $enseignant->programmations()->count();
        });
        
        return view('app.lettres-mission.index', compact('enseignants', 'ufr'));
    }
    
    /**
     * Générer et télécharger la lettre de mission pour un enseignant
     */
    public function generer($enseignant_id)
    {
        $enseignant_id = decryptid($enseignant_id);
        
        if (!$enseignant_id) {
            return redirect()->route('lettres-mission.index')->with('error', 'Enseignant non trouvé.');
        }
        
        $ufr = getUfr();
        $enseignant = User::find($enseignant_id);
        
        if (!$enseignant) {
            return redirect()->route('lettres-mission.index')->with('error', 'Enseignant non trouvé.');
        }
        
        $cours = [];
        $cycles = Cycle::get();
        
        foreach ($cycles as $k => $cycle) {
            $cours[$k] = getCoursByEnseignantByCycleByUfr($enseignant_id, $cycle->id, $ufr->id);
        }
        
        $cycleText = "cycle ";
        $nonVides = array_filter($cours, function ($coursCycle) {
            return !empty($coursCycle);
        });
        $count = count($nonVides);
        
        foreach ($nonVides as $i => $coursCycle) {
            $cycleText .= ($i + 1);
            if ($i < $count - 2) {
                $cycleText .= ", ";
            } elseif ($i === $count - 2) {
                $cycleText .= " et ";
            }
        }
        
        $cours = resumeCours($cours);

        $heures_theoriques = $cours['heures_theoriques'];
        // dd($cours);

        $justificationStyle = array(
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH,
        );
        $paper = new Paper();
        $paper->setSize('A4');
        // Créer une nouvelle instance de PhpWord
        $phpWord = new PhpWord();
        $textFontStyle = array(
            'name' => 'Times New Roman',
            'size' => 10,
        );

        
        $phpWord->addFontStyle('TextFont', $textFontStyle);
        $phpWord->addNumberingStyle(
            'multilevel',
            array(
                'type' => 'multilevel',
                'levels' => array(
                    array('format' => 'bullet', 'text' => '•', 'left' => 360, 'hanging' => 360, 'tabPos' => 720),

                )
            )
        );
        $section = $phpWord->addSection();
        $section->addText($ufr->lieu . ', le ' . formaterDate(Carbon::now()->format('Y-m-d')), null, array(
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::END,
        ));
        $section->addText('N°…………' . Carbon::now()->format('Y') . '/' . $ufr->universite->code . '/' . $ufr->code . '/D/DA/SGE/SPE');
        $section->addText('                                                                                                                         ' . $ufr->appellation_directeur . ',');
        $section->addText('                                                                                                                         A');
        $textRun = $section->addTextRun(['TextFont']);
        $textRun->addText('                                                                                                                         ' . $enseignant->civilite . ' ');
        $textRun->addText($enseignant->nom . ' ' . $enseignant->prenom . ',', array('bold' => true));

        $section->addText('                                                                                                                         Enseignant collaborateur');
        $section->addText('                                                                                                                         extérieur de ' . $ufr->code_designation);

        $section->addText('                                                                                                                         ' . strtoupper($ufr->lieu), null, array('bold' => true));
        $section->addText('');
        $textRun = $section->addTextRun(['TextFont', 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH]);
        $textRun->addText('Objet ', array('underline' => 'single'));
        $textRun->addText(': Lettre de mission au titre de l’année académique ' . getAnnee()->nom, array('bold' => true));
        $section->addText('          Cher partenaire,', null, $justificationStyle);
        $section->addText('          ' . $ufr->nom_designation . ' (' . $ufr->code . ') est heureuse de votre accord d’enseigner les cours recensés dans le tableau ci-dessous à ses étudiants du ' . $cycleText . '. Vous avez ainsi à charge de délivrer ' . $heures_theoriques . ' heures de cours (cours théoriques, travaux dirigés, travaux pratiques, ateliers/sorties pédagogiques/stages, y compris) aux apprenants. Les détails sur les cours et leurs programmations sont joints à cette lettre de mission.', null, $justificationStyle);
        $section->addText('          Comme vous le savez, ' . $ufr->code_designation . ' est une structure publique de formation professionnelle et de recherche dans les domaines de l’Economie appliquée et du Management des organisations. Elle a pour vocation première de mettre sur le marché du travail des cadres compétents dont les entreprises, les administrations et les autres organisations nationales et internationales, ont besoin pour participer efficacement au développement du Bénin, de la sous-région, de l’Afrique et du reste du monde.', null, $justificationStyle);
        $section->addText('          En tant qu’Enseignant Collaborateur Extérieur (ECE) de ' . $ufr->code_designation . ', vous participez au grand projet public de développement et de formation des cadres de demain.', null, $justificationStyle);
        $section->addText('          Pour rendre notre collaboration officielle, nous vous ferons signer un contrat de prestation intellectuelle. Mais déjà, nous voulons rappeler dans cette lettre de mission quelques clauses du contrat :', null, $justificationStyle);

        $section->addText('1- Dispenser les cours dans le respect des masses horaires et des périodes figurant sur les programmations signées. Il en découle que :', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('En cas de constat d’absence au cours non signalée à l’Administration par les voies pertinentes 72 heures à l’avance, celle-ci se réserve le droit de remplacer l’ECE ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('Aucun ECE n’est autorisé à démarrer un cours sur sa propre initiative, sans autorisation préalable ou programmation signée des services compétents de l’Ecole. Tout cours démarré à l’insu de l’Administration ne sera ni pris en compte dans le point des heures de vacation, ni payé ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('L’Administration de ' . $ufr->code_designation . ' se réserve le droit de modifier les affectations de cours entre enseignants d’une année académique à l’autre.', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));


        $section->addText('2- Discuter du syllabus du cours avec le Chef de Département, son adjoint concerné et le Chef du Service de Programmation et Examens et le déposer à l’Administration avant le démarrage du cours ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('3- Remettre un support de cours complet aux étudiants au début du cours ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('4- Faire deux évaluations aux apprenants afin qu’ils aient par matière deux notes à savoir :', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('Une note de contrôle continu (interrogation écrite/travaux pratiques/travaux de groupes ou exposés notés) ; cette note comptera pour 25% et sera déposée au bureau du Chef Division-Correction en pool de ' . $ufr->code_designation . '. A cet effet, l’Administration remettra deux exemplaires de la liste des étudiants à l’enseignant pour y reporter les notes. Un exemplaire signé sera déposé à l’Administration tandis que le second sera gardé par l’ECE.', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('Une note d’examen terminal fait sur feuille de composition de ' . $ufr->code_designation . ' et organisé par l’Administration. Cette note comptera pour 75%. A ce niveau, l’enseignant réserve les deux dernières heures de son cours pour la composition. L’examen se fera à la dernière séance de cours ou au plus tard le samedi suivant la fin du cours.', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('5- Remplir les cahiers de textes et les fiches de présence à chaque séance avec mention de l’heure de début et de fin et arrêter le cours avec signature en indiquant la masse horaire totale accomplie. Ces documents servent de base d’évaluation des charges horaires. A ce propos, l’enseignant est tenu par l’obligation d’objectivité dans le report des heures de cours. En tout état de cause, c’est la masse horaire effective figurant dans lesdits documents et figurant dans les limites accordées qui sera prise en compte dans l’élaboration du point des cours et le paiement.', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('6- Par ailleurs, conformément à l’arrêté ministériel année 2022 N°0388/MESRS/DC/SGM/DPAF/DGES/CJ/SA 055SGG22 du 03 août 2022, dans les universités publiques du Bénin, les enseignements sont dispensés sous formes de :', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addListItem('cours théoriques (CT) ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('travaux dirigés (TD) ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('travaux pratiques (TP) ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('ateliers/sorties pédagogiques/stages.', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('Les parités des autres formes d’enseignement sont fixées comme suit :', null, array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addListItem('une (01) heure de cours théorique équivaut à une heure et demie (01h30) de travaux dirigés ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('une (01) heure de cours théorique équivaut à deux (02) heures de travaux pratiques ;', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addListItem('une (01) heure de cours théorique équivaut à cinq (05) heures d’ateliers/sorties pédagogiques/stages.', 0, null, 'multilevel', array('indent' => 2, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('7- Déposer l’épreuve d’examen terminal au secrétariat du Directeur-adjoint, deux jours au moins avant la composition ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('8- Corriger les feuilles de composition de l’examen terminal 72 heures au plus tard après la composition pour permettre aux apprenants d’avoir leurs notes dans les meilleurs délais (05 jours après la composition) ; reporter les notes ensemble avec un membre de l’administration et un responsable d’étudiant, en trois exemplaires dont une copie réservée à la direction académique, une copie à l’enseignant et une autre copie au responsable d’étudiant ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('9- Le paiement des honoraires de cours se fera après constat effectif du dépôt des épreuves des sessions nécessaires (normale et rattrapage le cas échéant) et de la correction des copies ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('10- Corriger lui-même ses copies ; en cas d’envoi d’assistants pour raison de force majeure, s’assurer que l’assistant a reçu l’autorisation pour donner des cours à ' . $ufr->code_designation . ' ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('11- Se faire évaluer par les apprenants. L’administration viendra à la fin de chaque composition pour assurer l’évaluation du cours ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('12- Encadrer les mémoires des étudiants selon les répartitions/affectations faites par l’Administration ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('13- Participer aux jurys de soutenances des mémoires et rapports de stage des apprenants ;', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));

        $section->addText('14- Enfin, en cas d’invitation expresse, votre présence est vivement souhaitée aux différentes réunions des enseignants, de départements et autres et ce, dans le cadre de l’animation de la gestion participative de l’établissement. A cet effet, la liste de présences auxdites réunions fait foi de votre volonté de collaborer avec l’Ecole.', null, array('indent' => 1, 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH));
        $section->addText('          Je vous saurai gré, cher partenaire, des dispositions efficientes que vous prendriez en vue de vous conformer à la présente lettre de mission qui complète votre contrat de prestation de service signé avec ' . $ufr->code_designation . '.', null, $justificationStyle);
        $section->addText('');
        $section->addText('');
        $section->addText('');
        $section->addText('');
        $section->addText($ufr->directeur, array('size' => 12, 'underline' => 'single', 'bold' => true), array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::END));
        $section->addText('Maître de Conférences agrégé', array('size' => 8, 'italic' => true), array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::END));
        $section->addText('');
        $section->addText('PJ : Liste détaillée des cours confiés à l’ECE au titre de ' . getAnnee()->nom . '.', array('size' => 8, 'italic' => true));
        $section->addText('');
        $section->addText('');
        $section->addText('Cours à dispenser au titre de l’année académique ' . getAnnee()->nom, array('size' => 15, 'bold' => true), array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER));
        $textRun = $section->addTextRun(['TextFont', 'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
        $section->addText('');
        $textRun->addText('Enseignant : ');
        $textRun->addText($enseignant->nom . ' ' . $enseignant->prenom, array('bold' => true));
        $section->addText('');

        $tableStyle = array(
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 50,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
        );
        $table = $section->addTable($tableStyle);
        $table->addRow();
        $table->addCell(500)->addText('N°', array('bold' => true));
        $table->addCell()->addText('Cycle d\'étude', array('bold' => true));
        $table->addCell()->addText('Cours', array('bold' => true));
        $table->addCell()->addText('Masses horaires', array('bold' => true));
        $table->addCell()->addText('Groupes pédagogiques', array('bold' => true));
        $table->addCell(2500)->addText('Observations', array('bold' => true));


        foreach ($cours['details'] as $key => $item) {
            $classe = rechercherClasse($item['classe_id']);
            $ecue = rechercherEcue($item['ecue_id']);
            $table->addRow();
            $table->addCell()->addText($key + 1);
            $table->addCell()->addText('Cycle' . $classe->cycle->id);
            $table->addCell()->addText($ecue->nom);
            $table->addCell()->addText($item['heure_theorique'] . 'H');
            $table->addCell()->addText($classe->code);
            $table->addCell()->addText('');
        }
        $table->addRow();
        $table->addCell(3, array('gridSpan' => 3, 'align' => 'center'))->addText('Total', array('bold' => true));
        $table->addCell()->addText($cours['heures_theoriques'] . 'H', array('bold' => true, 'align' => 'center'));
        $table->addCell()->addText('/', array('align' => 'center'));
        $table->addCell()->addText('/', array('align' => 'center'));

        $section->addText('');
        $section->addText('');
        $section->addText('');

        $section->addText($ufr->appellation_directeur . ',', array('size' => 12), array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER));


        $section->addText('');
        $section->addText('');
        $section->addText($ufr->directeur, array('size' => 12, 'underline' => 'single', 'bold' => true), array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER));
        $section->addText('Maître de Conférences agrégé', array('size' => 8, 'italic' => true), array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER));


        // Enregistrer le document Word dans un fichier temporaire
        $tempFilePath = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFilePath);

        // Télécharger le fichier Word
        return response()->download($tempFilePath, 'Lettre-de-mission-' . $enseignant->nom . '-' . $enseignant->prenom . '-' . getAnnee()->nom . '.docx')->deleteFileAfterSend(true);
    }
}